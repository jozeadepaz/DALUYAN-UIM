<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use PDO;
use RuntimeException;

class FundRequests extends BaseController
{
    private function db(): PDO
    {
        $this->loadDaluyanDb();
        daluyan_session_start();
        return daluyan_db();
    }

    private function user(): array
    {
        $user = daluyan_current_user();
        if ($user === null) {
            throw new RuntimeException('Please sign in again.');
        }
        return $user;
    }

    private function mayReview(array $user): bool
    {
        return daluyan_can_review_fund_requests($user);
    }

    private function notify(array $request, string $kind): bool
    {
        $from = getenv('DALUYAN_MAIL_FROM');
        if (!is_string($from) || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $status = $kind === 'confirmation' ? 'received and is awaiting CommFIMA review'
            : ($kind === 'released' ? 'released' : 'rejected');
        $subject = 'DALUYAN Fund Request ' . $request['request_code'];
        $remarks = trim((string) ($request['review_remarks'] ?? ''));
        $body = "Your fund request {$request['request_code']} has been {$status}.";
        if ($remarks !== '') {
            $body .= "\n\nReview remarks: {$remarks}";
        }
        $headers = "From: DALUYAN SSC-UIM <{$from}>\r\nContent-Type: text/plain; charset=UTF-8";
        return @mail((string) $request['submitter_email'], $subject, $body, $headers);
    }

    public function submit(): ResponseInterface
    {
        $storedFiles = [];
        try {
            $db = $this->db();
            $user = $this->user();
            $post = $this->request->getPost();
            $required = ['total_amount', 'event_name', 'complete_event_name', 'project_head_name', 'project_head_position'];
            $maximumLengths = [
                'total_amount' => 15, 'event_name' => 180, 'complete_event_name' => 255,
                'project_head_name' => 200, 'project_head_position' => 120,
            ];
            foreach ($required as $field) {
                if (!isset($post[$field]) || !is_string($post[$field]) || trim($post[$field]) === ''
                    || mb_strlen(trim($post[$field])) > $maximumLengths[$field]) {
                    return redirect()->back()->withInput()->with('error', 'Complete all required fund request fields.');
                }
            }
            if (empty($post['privacy_consent'])) {
                return redirect()->back()->withInput()->with('error', 'Privacy consent is required.');
            }
            $amount = filter_var($post['total_amount'], FILTER_VALIDATE_FLOAT);
            if ($amount === false || $amount <= 0 || $amount > 999999999.99) {
                return redirect()->back()->withInput()->with('error', 'Enter a valid total amount in PHP.');
            }

            $resolution = $this->request->getFile('resolution_pdf');
            $signature = $this->request->getFile('esignature');
            if ($resolution === null || !$resolution->isValid() || $resolution->getSize() === false
                || $resolution->getSize() > 100 * 1024 * 1024 || $resolution->getMimeType() !== 'application/pdf') {
                return redirect()->back()->withInput()->with('error', 'Upload a valid resolution PDF up to 100 MB.');
            }

            // The profile page keeps one signature per account; when the form
            // leaves the file input empty the saved image is attached instead.
            $signatureMime = null;
            $savedSignature = null;
            $signatureUploaded = $signature !== null && $signature->isValid()
                && $signature->getSize() !== false && $signature->getSize() > 0;
            if ($signatureUploaded) {
                $signatureMime = (string) $signature->getMimeType();
                if ($signature->getSize() > 10 * 1024 * 1024
                    || !in_array($signatureMime, ['image/png', 'image/jpeg', 'image/webp'], true)) {
                    return redirect()->back()->withInput()->with('error', 'Upload a valid PNG, JPG, or WEBP e-signature up to 10 MB.');
                }
            } elseif (!empty($post['use_saved_signature'])) {
                $savedSignature = daluyan_user_signature((int) $user['id']);
                if ($savedSignature === null) {
                    return redirect()->back()->withInput()->with('error', 'Your saved e-signature is no longer available. Upload an image or save a new one in My profile.');
                }
                $signatureMime = (string) $savedSignature['mime'];
            } else {
                return redirect()->back()->withInput()->with('error', 'Upload a valid PNG, JPG, or WEBP e-signature up to 10 MB.');
            }

            $directory = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'fund-requests' . DIRECTORY_SEPARATOR;
            if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
                throw new RuntimeException('Fund request storage is unavailable.');
            }
            $resolutionName = $resolution->getRandomName();
            $resolution->move($directory, $resolutionName);
            $storedFiles[] = $directory . $resolutionName;
            if ($signatureUploaded) {
                $signatureName = $signature->getRandomName();
                $signature->move($directory, $signatureName);
            } else {
                // Each request keeps its own snapshot, so replacing the saved
                // signature later never rewrites a filed request.
                $extension = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'][$signatureMime] ?? 'png';
                $signatureName = bin2hex(random_bytes(16)) . '.' . $extension;
                if (!copy((string) $savedSignature['path'], $directory . $signatureName)) {
                    throw new RuntimeException('The saved e-signature could not be attached.');
                }
            }
            $storedFiles[] = $directory . $signatureName;

            $code = '';
            $alphabet = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            for ($attempt = 0; $attempt < 10; $attempt++) {
                $suffix = '';
                for ($index = 0; $index < 4; $index++) {
                    $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
                }
                $code = 'SSC-FRQ-' . date('Ymd') . '-' . $suffix;
                $check = $db->prepare('SELECT 1 FROM fund_requests WHERE request_code = :code');
                $check->execute(['code' => $code]);
                if ($check->fetchColumn() === false) {
                    break;
                }
                $code = '';
            }
            if ($code === '') {
                throw new RuntimeException('Unable to assign a unique request code.');
            }

            $statement = $db->prepare(
                'INSERT INTO fund_requests (request_code, submitter_id, submitter_email, total_amount, event_name, complete_event_name,
                 project_head_name, project_head_position, resolution_file, esignature_file, privacy_consent, status, confirmation_email_status)
                 VALUES (:code, :user_id, :email, :amount, :event, :complete_event, :head, :position, :resolution, :signature, 1, \'pending\', \'pending\')'
            );
            $statement->execute([
                'code' => $code, 'user_id' => $user['id'], 'email' => $user['email'], 'amount' => $amount,
                'event' => trim($post['event_name']), 'complete_event' => trim($post['complete_event_name']),
                'head' => trim($post['project_head_name']), 'position' => trim($post['project_head_position']),
                'resolution' => $resolutionName, 'signature' => $signatureName,
            ]);
            $id = (int) $db->lastInsertId();
            $fetch = $db->prepare('SELECT * FROM fund_requests WHERE id = :id');
            $fetch->execute(['id' => $id]);
            $row = $fetch->fetch(PDO::FETCH_ASSOC);
            $sent = is_array($row) && $this->notify($row, 'confirmation');
            $db->prepare('UPDATE fund_requests SET confirmation_email_status = :status, confirmation_sent_at = :sent_at WHERE id = :id')
                ->execute(['status' => $sent ? 'sent' : 'failed', 'sent_at' => $sent ? date('Y-m-d H:i:s') : null, 'id' => $id]);

            // The officer may keep the image they just uploaded for future
            // requests. This runs on its own so a storage problem cannot roll
            // back a request that is already filed.
            if ($signatureUploaded && !empty($post['remember_signature'])) {
                try {
                    $extension = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'][$signatureMime] ?? 'png';
                    $profileName = 'user-' . (int) $user['id'] . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
                    if (copy($directory . $signatureName, daluyan_signature_directory() . $profileName)) {
                        $replaced = daluyan_update_user_signature((int) $user['id'], $profileName, $signatureMime);
                        if (is_string($replaced) && $replaced !== '') {
                            $previous = daluyan_signature_path($replaced);
                            if (is_file($previous)) {
                                @unlink($previous);
                            }
                        }
                    }
                } catch (\Throwable $error) {
                    log_message('error', 'Saved e-signature update failed: {message}', ['message' => $error->getMessage()]);
                }
            }

            return redirect()->to('/fund-requests/confirmation/' . rawurlencode($code));
        } catch (\Throwable $error) {
            foreach ($storedFiles as $storedFile) {
                if (is_file($storedFile)) {
                    @unlink($storedFile);
                }
            }
            log_message('error', 'Fund request submission failed: {message}', ['message' => $error->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'The fund request could not be submitted. Check the form and try again.');
        }
    }

    public function confirmation(string $code): string|ResponseInterface
    {
        $db = $this->db();
        $user = $this->user();
        $statement = $db->prepare('SELECT request_code, submitter_email, status FROM fund_requests WHERE request_code = :code AND submitter_id = :user_id');
        $statement->execute(['code' => $code, 'user_id' => $user['id']]);
        $request = $statement->fetch(PDO::FETCH_ASSOC);
        if (!is_array($request)) {
            return $this->response->setStatusCode(404)->setBody('Fund request not found.');
        }
        return view('pages/fund_confirmation', ['request' => $request]);
    }

    public function index(): string|ResponseInterface
    {
        $db = $this->db();
        $user = $this->user();
        if (!$this->mayReview($user)) {
            return $this->response->setStatusCode(403)->setBody('CommFIMA access is required.');
        }
        // Released and rejected requests are filed in the Archive, so the review
        // page only lists requests that still need a decision.
        $requests = $db->query("SELECT * FROM fund_requests WHERE status = 'pending' ORDER BY created_at ASC, id ASC LIMIT 300")->fetchAll(PDO::FETCH_ASSOC);
        $counts = ['pending' => 0, 'released' => 0, 'rejected' => 0];
        $totalAmount = 0.0;
        foreach ($db->query('SELECT status, COUNT(*) AS total, COALESCE(SUM(total_amount), 0) AS amount FROM fund_requests GROUP BY status')->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $statusKey = (string) $row['status'];
            if (isset($counts[$statusKey])) {
                $counts[$statusKey] = (int) $row['total'];
            }
            $totalAmount += (float) $row['amount'];
        }
        return view('executive/fund_requests', [
            'user' => $user, 'requests' => $requests,
            'counts' => $counts, 'totalAmount' => $totalAmount,
            'activePage' => 'fund-requests', 'title' => 'Fund Requests', 'headerTitle' => 'Fund Request Review',
            'csrfToken' => htmlspecialchars((string) ($_SESSION['csrf'] ?? ''), ENT_QUOTES, 'UTF-8'),
        ]);
    }

    /**
     * The Fund Requests tab of the member workspace.
     *
     * Every officer reaches this page: it lists the requests they filed
     * themselves, with their own status, decision remarks, and attachments. What
     * changes with access is what else the tab offers — CommFIMA, the finance
     * offices, and the oversight keep the review queue one click away.
     */
    public function myRequests(): string|ResponseInterface|RedirectResponse
    {
        $db = $this->db();
        $user = $this->user();
        // The review seats own the executive shell, where the queue already
        // lists their own filings, so the member tab is not drawn for them.
        if (daluyan_is_executive_workspace_user($user)) {
            return redirect()->to('/executive/fund-requests');
        }
        $statement = $db->prepare(
            'SELECT id, request_code, event_name, complete_event_name, project_head_name, project_head_position,
                    total_amount, status, review_remarks, reviewed_at, created_at
             FROM fund_requests WHERE submitter_id = :user_id
             ORDER BY created_at DESC, id DESC LIMIT 100'
        );
        $statement->execute(['user_id' => (int) $user['id']]);
        $requests = $statement->fetchAll(PDO::FETCH_ASSOC);

        $counts = ['pending' => 0, 'released' => 0, 'rejected' => 0];
        $totalAmount = 0.0;
        foreach ($requests as $request) {
            $status = (string) $request['status'];
            if (isset($counts[$status])) {
                $counts[$status]++;
            }
            $totalAmount += (float) $request['total_amount'];
        }

        $canReview = $this->mayReview($user);
        $queueCount = 0;
        if ($canReview) {
            $queueCount = (int) $db->query("SELECT COUNT(*) FROM fund_requests WHERE status = 'pending'")->fetchColumn();
        }

        return view('member/fund_requests', [
            'user' => $user, 'requests' => $requests,
            'counts' => $counts, 'totalAmount' => $totalAmount,
            'canReview' => $canReview, 'queueCount' => $queueCount,
            'activePage' => 'fund', 'title' => 'Fund Requests', 'headerTitle' => 'Fund Requests / My Dashboard',
            'csrfToken' => htmlspecialchars((string) ($_SESSION['csrf'] ?? ''), ENT_QUOTES, 'UTF-8'),
        ]);
    }

    public function review(int $id): ResponseInterface
    {
        try {
            $db = $this->db();
            $user = $this->user();
            if (!$this->mayReview($user)) {
                return $this->response->setStatusCode(403)->setBody('CommFIMA access is required.');
            }
            $decision = (string) $this->request->getPost('decision');
            $remarks = trim((string) $this->request->getPost('remarks'));
            if (!in_array($decision, ['released', 'rejected'], true) || ($decision === 'rejected' && $remarks === '') || mb_strlen($remarks) > 4000) {
                return redirect()->back()->with('error', 'Choose release or rejection and provide required remarks.');
            }
            $db->beginTransaction();
            $find = $db->prepare('SELECT * FROM fund_requests WHERE id = :id FOR UPDATE');
            $find->execute(['id' => $id]);
            $row = $find->fetch(PDO::FETCH_ASSOC);
            if (!is_array($row) || $row['status'] !== 'pending') {
                $db->rollBack();
                return redirect()->back()->with('error', 'This request has already been reviewed.');
            }
            $db->prepare('UPDATE fund_requests SET status = :status, review_remarks = :remarks, reviewed_by = :reviewer, reviewed_at = NOW(), notification_email_status = \'pending\' WHERE id = :id')
                ->execute(['status' => $decision, 'remarks' => $remarks ?: null, 'reviewer' => $user['id'], 'id' => $id]);
            $db->commit();
            $row['status'] = $decision;
            $row['review_remarks'] = $remarks;
            $sent = $this->notify($row, $decision);
            $db->prepare('UPDATE fund_requests SET notification_email_status = :status, notification_sent_at = :sent_at WHERE id = :id')
                ->execute(['status' => $sent ? 'sent' : 'failed', 'sent_at' => $sent ? date('Y-m-d H:i:s') : null, 'id' => $id]);
            return redirect()->back()->with($sent ? 'message' : 'warning', $sent ? 'Fund request review saved and email sent.' : 'Review saved. Email failed; use Retry email to send it later.');
        } catch (\Throwable $error) {
            if (isset($db) && $db->inTransaction()) {
                $db->rollBack();
            }
            log_message('error', 'Fund request review failed: {message}', ['message' => $error->getMessage()]);
            return redirect()->back()->with('error', 'Unable to save the review.');
        }
    }

    public function retryEmail(int $id): ResponseInterface
    {
        $db = $this->db();
        $user = $this->user();
        if (!$this->mayReview($user)) {
            return $this->response->setStatusCode(403)->setBody('CommFIMA access is required.');
        }
        $find = $db->prepare('SELECT * FROM fund_requests WHERE id = :id AND status <> \'pending\'');
        $find->execute(['id' => $id]);
        $row = $find->fetch(PDO::FETCH_ASSOC);
        if (!is_array($row)) {
            return redirect()->back()->with('error', 'Reviewed fund request not found.');
        }
        $sent = $this->notify($row, (string) $row['status']);
        $db->prepare('UPDATE fund_requests SET notification_email_status = :status, notification_sent_at = :sent_at WHERE id = :id')
            ->execute(['status' => $sent ? 'sent' : 'failed', 'sent_at' => $sent ? date('Y-m-d H:i:s') : null, 'id' => $id]);
        return redirect()->back()->with($sent ? 'message' : 'error', $sent ? 'Notification email sent.' : 'Email could not be sent.');
    }

    public function retryConfirmation(int $id): ResponseInterface
    {
        $db = $this->db();
        $user = $this->user();
        if (!$this->mayReview($user)) {
            return $this->response->setStatusCode(403)->setBody('CommFIMA access is required.');
        }
        $find = $db->prepare('SELECT * FROM fund_requests WHERE id = :id');
        $find->execute(['id' => $id]);
        $row = $find->fetch(PDO::FETCH_ASSOC);
        if (!is_array($row) || $row['confirmation_email_status'] === 'sent') {
            return redirect()->back()->with('error', 'Confirmation email is already sent or the request does not exist.');
        }
        $sent = $this->notify($row, 'confirmation');
        $db->prepare('UPDATE fund_requests SET confirmation_email_status = :status, confirmation_sent_at = :sent_at WHERE id = :id')
            ->execute(['status' => $sent ? 'sent' : 'failed', 'sent_at' => $sent ? date('Y-m-d H:i:s') : null, 'id' => $id]);
        return redirect()->back()->with($sent ? 'message' : 'error', $sent ? 'Confirmation email sent.' : 'Confirmation email could not be sent.');
    }

    /**
     * A request may be opened by the officer who filed it, or by a reviewer.
     *
     * The member workspace is behind the `auth` filter, not the executive one,
     * so the ownership rule has to hold here on its own.
     */
    private function canOpenRequest(array $request, array $user, bool $reviewerSeat): bool
    {
        if ((int) $request['submitter_id'] === (int) $user['id']) {
            return true;
        }
        return $reviewerSeat && $this->mayReview($user);
    }

    private function serveSummary(int $id, bool $reviewerSeat): ResponseInterface
    {
        $db = $this->db();
        $user = $this->user();
        $statement = $db->prepare('SELECT * FROM fund_requests WHERE id = :id');
        $statement->execute(['id' => $id]);
        $request = $statement->fetch(PDO::FETCH_ASSOC);
        if (!is_array($request)) {
            return $this->response->setStatusCode(404)->setBody('Fund request not found.');
        }
        if (!$this->canOpenRequest($request, $user, $reviewerSeat)) {
            return $this->response->setStatusCode(403)->setBody('CommFIMA access is required.');
        }
        return $this->response->setHeader('Content-Type', 'text/html; charset=UTF-8')
            ->setHeader('Content-Disposition', 'inline; filename="' . $request['request_code'] . '-summary.html"')
            ->setBody(view('pages/fund_summary', ['request' => $request]));
    }

    private function serveFile(int $id, string $kind, bool $reviewerSeat): ResponseInterface
    {
        $db = $this->db();
        $user = $this->user();
        $column = $kind === 'resolution' ? 'resolution_file' : ($kind === 'signature' ? 'esignature_file' : null);
        if ($column === null) {
            return $this->response->setStatusCode(404)->setBody('File not found.');
        }
        $statement = $db->prepare("SELECT {$column} AS filename, submitter_id FROM fund_requests WHERE id = :id");
        $statement->execute(['id' => $id]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        if (!is_array($row)) {
            return $this->response->setStatusCode(404)->setBody('File not found.');
        }
        if (!$this->canOpenRequest($row, $user, $reviewerSeat)) {
            return $this->response->setStatusCode(403)->setBody('CommFIMA access is required.');
        }
        $filename = $row['filename'];
        if (!is_string($filename) || $filename === '') {
            return $this->response->setStatusCode(404)->setBody('File not found.');
        }
        $path = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'fund-requests' . DIRECTORY_SEPARATOR . basename($filename);
        if (!is_file($path)) {
            return $this->response->setStatusCode(404)->setBody('File not found.');
        }
        return $this->response->download($path, null, true);
    }

    /** Printed summary of a request, as reached from the review queue. */
    public function summary(int $id): ResponseInterface
    {
        return $this->serveSummary($id, true);
    }

    /** One attachment of a request, as reached from the review queue. */
    public function file(int $id, string $kind): ResponseInterface
    {
        return $this->serveFile($id, $kind, true);
    }

    /**
     * The same documents, reached from the officer's own Fund Requests tab.
     *
     * These sit under my-dashboard so the executive filter does not turn an
     * officer away from their own filing; only the submitter gets through.
     */
    public function mySummary(int $id): ResponseInterface
    {
        return $this->serveSummary($id, false);
    }

    public function myFile(int $id, string $kind): ResponseInterface
    {
        return $this->serveFile($id, $kind, false);
    }
}
