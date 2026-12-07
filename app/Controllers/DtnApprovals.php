<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * Serves a document attached when a DTN request is released.
 *
 * A release may carry several documents, so the route identifies one stored
 * file rather than the request. The file lives under
 * writable/uploads/dtn-approvals, so the only way to read it is through this
 * action: the requestor who filed the request, the officer who filed it for
 * them, and the Secretariat reviewers may download it.
 */
class DtnApprovals extends BaseController
{
    public function download(int $fileId): ResponseInterface
    {
        $this->loadDaluyanDb();
        daluyan_session_start();

        $user = daluyan_current_user();
        if ($user === null) {
            return redirect()->to('/login');
        }

        $file = daluyan_dtn_approval_file($fileId);
        if ($file === null) {
            return $this->response->setStatusCode(404)->setBody('The approval document is not available.');
        }

        $owns = (int) $file['requesterId'] === (int) $user['id']
            || (int) $file['submittedById'] === (int) $user['id'];
        if (!$owns && !daluyan_user_can_review_dtn($user)) {
            return $this->response->setStatusCode(403)->setBody('You do not have access to this document.');
        }

        $downloadName = is_string($file['originalName']) && trim($file['originalName']) !== ''
            ? $file['originalName']
            : basename((string) $file['path']);
        // The uploaded name is user supplied, so quotes, backslashes and control
        // characters are dropped before it goes into the header.
        $downloadName = trim((string) preg_replace('/[\x00-\x1F\x7F"\\\\]/', '', $downloadName));
        if ($downloadName === '') {
            $downloadName = basename((string) $file['path']);
        }

        // The second argument of download() is the binary payload: passing null
        // makes CodeIgniter stream the stored file instead of treating a string
        // as its content. The requestor facing name is set afterwards because
        // that path only ever uses basename($path).
        return $this->response
            ->download((string) $file['path'], null, true)
            ->setHeader('Content-Disposition', sprintf(
                'attachment; filename="%s"; filename*=UTF-8\'\'%s',
                addslashes($downloadName),
                rawurlencode($downloadName)
            ))
            ->setHeader('Cache-Control', 'no-store, private')
            ->setHeader('X-Content-Type-Options', 'nosniff');
    }
}
