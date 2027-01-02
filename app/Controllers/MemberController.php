<?php
class MemberController extends Controller
{
    public function account(): void
    {
        $this->requireRole('Member');
        $this->layout('member/account', ['title' => 'My Account', 'active' => '/member/account']);
    }
}
