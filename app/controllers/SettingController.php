<?php
class SettingController extends Controller {
    public function __construct() {
        Auth::requireLogin();
        Auth::requireRole(['super_admin']);
    }

    public function index() {
        $data = [
            'title' => 'Settings'
        ];

        $this->view('settings/index', $data);
    }
}