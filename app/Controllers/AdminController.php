<?php
class AdminController extends Controller
{
    public function dashboard(): void
    {
        $this->requireRole('Admin');
        $this->layout('admin/dashboard', ['title' => 'Dashboard', 'active' => '/admin/dashboard']);
    }
}
