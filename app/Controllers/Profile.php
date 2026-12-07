<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Profile extends BaseController
{
    /**
     * Same limits the fund request form applies to an attached signature, so an
     * image that the profile accepts is always accepted at submission time.
     */
    private const MAX_SIGNATURE_BYTES = 10 * 1024 * 1024;
    private const SIGNATURE_TYPES = [
        'image/png'  => 'png',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp',
    ];

    private function boot(): ?array
    {
        $this->loadDaluyanDb();
        daluyan_session_start();
        return daluyan_current_user();
    }

    public function index(): string|ResponseInterface
    {
        $user = $this->boot();
        if ($user === null) {
            return redirect()->to('/login');
        }
        $profile = daluyan_user_profile((int) $user['id']);
        if ($profile === null) {
            return $this->response->setStatusCode(404)->setBody('Account not found.');
        }
        return view('pages/profile', [
            'user'      => $user,
            'profile'   => $profile,
            'signature' => daluyan_user_signature((int) $user['id']),
            'csrf'      => htmlspecialchars((string) ($_SESSION['csrf'] ?? ''), ENT_QUOTES, 'UTF-8'),
        ]);
    }

    /**
     * Save the editable profile details: the contact number and, optionally, a
     * new e-signature image. The superseded image is deleted only after the new
     * one is stored, so a failed upload never leaves the account without a
     * signature.
     */
    public function save(): ResponseInterface
    {
        $user = $this->boot();
        if ($user === null) {
            return redirect()->to('/login');
        }
        $userId = (int) $user['id'];
        $post = $this->request->getPost();
        $contact = trim((string) ($post['contact_number'] ?? ''));
        if ($contact !== '' && (!preg_match('/^[0-9+()\-\s]{7,32}$/', $contact) || mb_strlen($contact) > 32)) {
            return redirect()->to('/profile')->with('error', 'Enter a valid contact number using digits, spaces, +, -, or parentheses.');
        }

        $storedFile = null;
        try {
            $file = $this->request->getFile('esignature');
            $uploaded = $file !== null && $file->isValid()
                && $file->getSize() !== false && $file->getSize() > 0;
            if ($uploaded) {
                if ($file->getSize() > self::MAX_SIGNATURE_BYTES) {
                    return redirect()->to('/profile')->with('error', 'The e-signature must be 10 MB or smaller.');
                }
                $mime = (string) $file->getMimeType();
                if (!isset(self::SIGNATURE_TYPES[$mime])) {
                    return redirect()->to('/profile')->with('error', 'Upload a PNG, JPG, or WEBP image for the e-signature.');
                }
                if (@getimagesize((string) $file->getTempName()) === false) {
                    return redirect()->to('/profile')->with('error', 'That file is not a readable image.');
                }
                $storedFile = 'user-' . $userId . '-' . bin2hex(random_bytes(8)) . '.' . self::SIGNATURE_TYPES[$mime];
                if (!$file->move(daluyan_signature_directory(), $storedFile)) {
                    $storedFile = null;
                    return redirect()->to('/profile')->with('error', 'The e-signature could not be stored. Try again.');
                }
                $replaced = daluyan_update_user_signature($userId, $storedFile, $mime);
            } elseif (!empty($post['remove_signature'])) {
                $replaced = daluyan_update_user_signature($userId, null, null);
            } else {
                $replaced = null;
            }

            daluyan_update_user_contact($userId, $contact === '' ? null : $contact);

            if (is_string($replaced) && $replaced !== '' && $replaced !== $storedFile) {
                $previous = daluyan_signature_path($replaced);
                if (is_file($previous)) {
                    @unlink($previous);
                }
            }
        } catch (Throwable $error) {
            if ($storedFile !== null) {
                $orphan = daluyan_signature_directory() . $storedFile;
                if (is_file($orphan)) {
                    @unlink($orphan);
                }
            }
            log_message('error', 'Profile update failed: {message}', ['message' => $error->getMessage()]);
            return redirect()->to('/profile')->with('error', 'The profile could not be saved. Try again.');
        }

        $message = $storedFile !== null
            ? 'E-signature saved. Fund requests will attach it for you from now on.'
            : (empty($post['remove_signature']) ? 'Profile updated.' : 'E-signature removed. Fund requests will ask for an image again.');

        return redirect()->to('/profile')->with('message', $message);
    }

    /**
     * Serve the signed-in account its own signature image. Fund request
     * reviewers keep reading the per-request snapshot instead, so replacing a
     * signature later never alters a filed request.
     */
    public function signature(): ResponseInterface
    {
        $user = $this->boot();
        if ($user === null) {
            return redirect()->to('/login');
        }
        $signature = daluyan_user_signature((int) $user['id']);
        if ($signature === null) {
            return $this->response->setStatusCode(404)->setBody('No e-signature saved.');
        }
        $body = file_get_contents($signature['path']);
        if ($body === false) {
            return $this->response->setStatusCode(404)->setBody('No e-signature saved.');
        }
        return $this->response
            ->setHeader('Content-Type', $signature['mime'])
            ->setHeader('Content-Disposition', 'inline; filename="e-signature"')
            ->setHeader('Cache-Control', 'no-store, private')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody($body);
    }
}
