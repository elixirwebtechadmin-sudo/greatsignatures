<?php

namespace App\Controllers;

use App\Models\EntrepreneurModel;

/**
 * POST /enquiry: the "Enquiry: Business" form on a profile and the
 * "Suggest a Profile" form under it. Messages are kept for Admin > Enquiries.
 */
class EnquiryController extends BaseController
{
    private const KINDS = ['business', 'suggest'];

    public function send()
    {
        $post    = fn (string $f, int $max) => mb_substr(trim(preg_replace('/\s+/u', ' ', (string) $this->request->getPost($f))), 0, $max);
        $kind    = in_array($this->request->getPost('kind'), self::KINDS, true) ? $this->request->getPost('kind') : 'business';
        $profile = (new EntrepreneurModel())->where('id', (int) $this->request->getPost('profile'))->where('is_active', 1)->first();
        $back    = $this->request->getPost('return') === 'page' ? base_url('suggest-a-profile')
            : ($profile ? base_url($profile['slug']) : base_url('unique-profiles'));
        $anchor  = $kind === 'suggest' ? '#suggest' : '#enquiry';

        // Robots fill every field, including this hidden one
        if ((string) $this->request->getPost('website_url') !== '') {
            return redirect()->to($back . $anchor)->with('enquiry_sent', $kind);
        }
        if (!service('throttler')->check('enquiry-' . md5((string) $this->request->getIPAddress()), 5, MINUTE)) {
            return $this->fail($back, $anchor, $kind, 'Too many messages in a short time. Please try again in a minute.');
        }

        $data = [
            'entrepreneur_id' => $profile['id'] ?? null,
            'kind'            => $kind,
            'name'            => $post('name', 120),
            'mobile'          => $post('mobile', 30),
            'email'           => $post('email', 191),
            'suggest_name'    => $kind === 'suggest' ? $post('suggest_name', 120) : '',
            'suggest_mobile'  => $kind === 'suggest' ? $post('suggest_mobile', 30) : '',
            'suggest_email'   => $kind === 'suggest' ? $post('suggest_email', 191) : '',
            'company'         => $kind === 'suggest' ? $post('company', 191) : '',
            'message'         => mb_substr(trim((string) $this->request->getPost('message')), 0, 3000),
            'ip'              => (string) $this->request->getIPAddress(),
            'created_at'      => date('Y-m-d H:i:s'),
        ];

        $isPhone = static fn ($v) => preg_match('/^\+?[\d\s()-]{7,20}$/', $v) && strlen(preg_replace('/\D/', '', $v)) >= 7;
        $isEmail = static fn ($v) => $v === '' || filter_var($v, FILTER_VALIDATE_EMAIL);
        $error = match (true) {
            $data['name'] === ''                                     => 'Please enter your name.',
            !$isPhone($data['mobile'])                               => 'Please enter your mobile number, with at least 7 digits.',
            !$isEmail($data['email'])                                => 'Please check your email address.',
            $kind === 'suggest' && !$isPhone($data['suggest_mobile']) => 'Please enter the mobile number of the person you are suggesting.',
            $kind === 'suggest' && !$isEmail($data['suggest_email'])  => 'Please check the email address of the person you are suggesting.',
            !db_connect()->tableExists('enquiries')                  => 'Sorry, messages cannot be received yet. Please try again later.',
            default                                                  => null,
        };
        if ($error !== null) {
            return $this->fail($back, $anchor, $kind, $error);
        }

        db_connect()->table('enquiries')->insert($data);
        return redirect()->to($back . $anchor)->with('enquiry_sent', $kind);
    }

    private function fail(string $back, string $anchor, string $kind, string $error)
    {
        return redirect()->to($back . $anchor)->withInput()->with('enquiry_error', ['kind' => $kind, 'text' => $error]);
    }
}
