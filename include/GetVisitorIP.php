<?php

namespace Genealogy\Include;

class GetVisitorIP
{
    function visitorIP()
    {
        $remote_addr = $_SERVER['REMOTE_ADDR'] ?? '';

        // Cloudflare sets this header itself, a visitor cannot fake it
        // when the website really is behind Cloudflare. Only trust it
        // when the request really comes from a Cloudflare address,
        // otherwise a visitor can send the header himself and pretend
        // to have another IP address.
        // Cloudflare ranges: https://www.cloudflare.com/ips/
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP']) && $this->isCloudflareAddress($remote_addr)) {
            return $_SERVER['HTTP_CF_CONNECTING_IP'];
        }

        // Remote address of visitor. Headers such as HTTP_CLIENT_IP and
        // HTTP_X_FORWARDED_FOR are not used: a visitor can send those
        // himself and pretend to have another IP address.
        return $remote_addr;
    }

    private function isCloudflareAddress($ip)
    {
        $ranges = [
            '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22',
            '104.16.0.0/13', '104.24.0.0/14', '108.162.192.0/18',
            '131.0.72.0/22', '141.101.64.0/18', '162.158.0.0/15',
            '172.64.0.0/13', '173.245.48.0/20', '188.114.96.0/20',
            '190.93.240.0/20', '197.234.240.0/22', '198.41.128.0/17',
            '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32',
            '2405:b500::/32', '2405:8100::/32', '2a06:98c0::/29',
            '2c0f:f248::/32',
        ];

        $ip_binary = @inet_pton($ip);
        if ($ip_binary === false) {
            return false;
        }

        foreach ($ranges as $range) {
            list($subnet, $bits) = explode('/', $range);
            $subnet_binary = @inet_pton($subnet);
            if ($subnet_binary === false || strlen($subnet_binary) !== strlen($ip_binary)) {
                continue;
            }
            $bytes = intdiv((int) $bits, 8);
            $rest_bits = (int) $bits % 8;
            if ($bytes > 0 && substr($ip_binary, 0, $bytes) !== substr($subnet_binary, 0, $bytes)) {
                continue;
            }
            if ($rest_bits === 0) {
                return true;
            }
            $mask = chr(0xff << (8 - $rest_bits) & 0xff);
            if (($ip_binary[$bytes] & $mask) === ($subnet_binary[$bytes] & $mask)) {
                return true;
            }
        }
        return false;
    }
}
