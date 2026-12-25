<?php

namespace Genealogy\Include;

class GetVisitorIP
{
    function visitorIP()
    {
        // Cloudflare sets this header itself, a visitor cannot fake it
        // when the website really is behind Cloudflare.
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            return $_SERVER['HTTP_CF_CONNECTING_IP'];
        }

        // Remote address of visitor. Headers such as HTTP_CLIENT_IP and
        // HTTP_X_FORWARDED_FOR are not used: a visitor can send those
        // himself and pretend to have another IP address.
        return $_SERVER['REMOTE_ADDR'] ?? '';
    }
}
