<?php

use App\Models\AuditLogModel;

if (! function_exists('format_audit_module_name')) {
    /**
     * Kemaskan nama modul supaya konsisten dalam audit_log.
     */
    function format_audit_module_name(string $module): string
    {
        $clean = trim($module);

        return match (strtolower($clean)) {
            'auth', 'authentication', 'login', 'logout' => 'Authentication',
            'contacts', 'contact', 'users', 'user', 'pengguna' => 'Contacts / Users',
            default => ucwords(str_replace(['_', '-'], ' ', $clean)),
        };
    }
}

if (! function_exists('save_audit_log')) {
    /**
     * Fungsi untuk menyimpan rekod ke dalam jadual audit_log.
     *
     * @param string $action  Tindakan yang dilakukan (cth: "CREATE_CONTACT").
     * @param string $module  Modul yang terlibat (cth: "Contacts").
     * @param array  $details Maklumat tambahan dalam format array (akan ditukar ke JSON).
     */
    function save_audit_log(string $action, string $module, array $details = []): void
    {
        $session = session();
        $request = \Config\Services::request();
        $model   = new AuditLogModel();

        $userId = $session->get('s_IdPengguna')
            ?? $session->get('user_id')
            ?? $session->get('id')
            ?? null;

        $userNama = $session->get('s_Nama')
            ?? $session->get('username')
            ?? $session->get('name')
            ?? $session->get('email')
            ?? 'System/Guest';

        $logData = [
            'user_id'    => $userId,
            'user_nama'  => $userNama,
            'action'     => strtoupper(trim($action)),
            'module'     => format_audit_module_name($module),
            'details'    => ! empty($details) ? json_encode($details, JSON_UNESCAPED_UNICODE) : null,
            'ip_address' => $request->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $model->insert($logData);
    }
}