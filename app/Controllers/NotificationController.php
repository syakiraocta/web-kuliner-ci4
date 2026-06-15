<?php

namespace App\Controllers;

use App\Models\KulinerModel;
use App\Models\ClosureReportModel;

class NotificationController extends BaseController
{
    /**
     * Fetch notifications array for both admin and contributor role
     */
    public function getNotificationsArray()
    {
        $role   = session()->get('role');
        $userId = session()->get('id');
        $notifications = [];

        if ($role === 'admin') {
            // 1. Get pending culinary submissions
            $kulinerModel = new KulinerModel();
            $pendingKuliners = $kulinerModel->where('status', 'pending')
                                            ->orderBy('created_at', 'desc')
                                            ->findAll();
            foreach ($pendingKuliners as $pk) {
                $notifications[] = [
                    'id'      => 'kuliner_' . $pk['id'], // 🟢 Tambahkan ID unik
                    'type'    => 'moderasi_kuliner',
                    'title'   => 'Moderasi Kuliner Baru',
                    'message' => 'Tempat "' . esc($pk['name']) . '" perlu diapprove/reject.',
                    'time'    => date('d M, H:i', strtotime($pk['created_at'])),
                    'link'    => site_url('admin/kuliner/moderation'),
                    'icon'    => 'bi-exclamation-circle text-warning'
                ];
            }

            // 2. Get pending closure reports
            $closureModel = new ClosureReportModel();
            $pendingClosures = $closureModel->select('closure_reports.*, kuliner.name as kuliner_name')
                                            ->join('kuliner', 'kuliner.id = closure_reports.kuliner_id')
                                            ->where('closure_reports.status', 'pending')
                                            ->orderBy('closure_reports.created_at', 'desc')
                                            ->findAll();
            foreach ($pendingClosures as $pc) {
                $notifications[] = [
                    'id'      => 'closure_' . $pc['id'], // 🟢 Tambahkan ID unik
                    'type'    => 'moderasi_tutup',
                    'title'   => 'Laporan Tutup Permanen',
                    'message' => 'Tempat "' . esc($pc['kuliner_name'] ?? 'Tempat') . '" dilaporkan tutup.',
                    'time'    => date('d M, H:i', strtotime($pc['created_at'])),
                    'link'    => site_url('admin/kuliner/moderation'),
                    'icon'    => 'bi-x-circle text-danger'
                ];
            }
        } elseif ($role === 'kontributor' && $userId) {
            // 1. Ambil data kuliner milik kontributor yang statusnya sudah disetujui/ditolak oleh admin
            $kulinerModel = new KulinerModel();
            $myKuliners = $kulinerModel->where('user_id', $userId)
                                       ->whereIn('status', ['approved', 'rejected'])
                                       ->orderBy('updated_at', 'desc')
                                       ->limit(10)
                                       ->findAll();

            // 🟢 TRICK LOGIKA SESSION: Ambil list ID kuliner yang sudah pernah dikirim ke layar browser kamu
            $shownNotifs = session()->get('shown_notifications') ?? [];

            foreach ($myKuliners as $mk) {
                // 🟢 Jika ID kuliner ini sudah pernah dimunculkan sekali, LEWATI (jangan dikirim lagi ke AJAX)
                if (in_array($mk['id'], $shownNotifs)) {
                    continue;
                }

                $statusLabel = $mk['status'] === 'approved' ? 'Disetujui' : 'Ditolak';
                $icon = $mk['status'] === 'approved' ? 'bi-check-circle text-success' : 'bi-slash-circle text-danger';
                
                $notifications[] = [
                    'id'      => $mk['id'], // 🟢 INI YANG KELUPAAN KEMARIN COK (Wajib dicatat ID-nya)
                    'type'    => 'status_kuliner',
                    'title'   => 'Pengajuan ' . $statusLabel,
                    'message' => 'Tempat "' . esc($mk['name']) . '" telah ' . strtolower($statusLabel) . ' oleh admin.',
                    'time'    => date('d M, H:i', strtotime($mk['updated_at'])),
                    'link'    => site_url('contributor/kuliner'),
                    'icon'    => $icon
                ];

                // 🟢 BLACKLIST DI TEMPAT: Tandai ID ini ke dalam session browser bahwa dia sudah sukses muncul di layar
                $shownNotifs[] = $mk['id'];
                session()->set('shown_notifications', $shownNotifs);
            }
        }

        return $notifications;
    }

    /**
     * JSON Endpoint for AJAX requests
     */
    public function get()
    {
        // Paksa browser tidak memakai cache biar datanya selalu fresh
        $this->response->setHeader('Cache-Control', 'no-store, max-age=0, no-cache');
        
        $notifications = $this->getNotificationsArray();

        return $this->response->setJSON([
            'status'        => 'success',
            'count'         => count($notifications),
            'notifications' => $notifications
        ]);
    }
}