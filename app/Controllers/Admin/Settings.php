<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\NotificationTemplateModel;
use App\Models\SettingModel;

class Settings extends BaseController
{
    protected SettingModel $settingModel;
    protected NotificationTemplateModel $templateModel;

    public function __construct()
    {
        $this->settingModel  = new SettingModel();
        $this->templateModel = new NotificationTemplateModel();
    }

    public function index(): string
    {
        $settings  = $this->settingModel->findAll();
        $templates = $this->templateModel->findAll();
        $db        = \Config\Database::connect();
        $waSettings = $db->table('whatsapp_settings')->get()->getRowArray();

        $configMap = [];
        foreach ($settings as $s) {
            $configMap[$s['setting_key']] = $s['setting_value'];
        }

        return view('admin/settings/index', [
            'title'      => 'Pengaturan Sistem & Template WhatsApp - SILANI POLMAN',
            'activeMenu' => 'settings',
            'config'     => $configMap,
            'templates'  => $templates,
            'waSettings' => $waSettings,
        ]);
    }

    public function saveGeneral()
    {
        $keys = [
            'app_name',
            'app_tagline',
            'office_name',
            'office_address',
            'helpdesk_phone',
            'helpdesk_email',
            'ticket_prefix',
        ];

        foreach ($keys as $key) {
            $val = $this->request->getPost($key);
            if ($val !== null) {
                SettingModel::setSetting($key, trim($val));
            }
        }

        $adminPhone = $this->request->getPost('admin_phone');
        if ($adminPhone !== null) {
            $db = \Config\Database::connect();
            $db->table('whatsapp_settings')->where('id', 1)->update([
                'admin_phone' => trim($adminPhone),
            ]);
        }

        return redirect()->to(site_url('admin/settings'))->with('success', 'Pengaturan umum berhasil disimpan.');
    }

    public function saveTemplate()
    {
        $id = (int) $this->request->getPost('template_id');
        $template = trim($this->request->getPost('template') ?? '');

        if (!$id || empty($template)) {
            return redirect()->back()->with('error', 'Template pesan tidak boleh kosong.');
        }

        $this->templateModel->update($id, [
            'template'   => $template,
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('admin/settings'))->with('success', 'Template pesan WhatsApp berhasil diperbarui.');
    }
}
