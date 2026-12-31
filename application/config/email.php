<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| PaperOn SMTP / Email Configuration
| -------------------------------------------------------------------
| All credentials are read from environment variables so no secrets
| are ever hardcoded into source control.
*/
$config['protocol']     = getenv('SMTP_HOST') ? 'smtp' : 'mail';
$config['smtp_host']    = getenv('SMTP_HOST') ?: '';
$config['smtp_port']    = (int) (getenv('SMTP_PORT') ?: 587);
$config['smtp_user']    = getenv('SMTP_USER') ?: '';
$config['smtp_pass']    = getenv('SMTP_PASS') ?: '';
$config['smtp_crypto']  = getenv('SMTP_CRYPTO') !== FALSE ? getenv('SMTP_CRYPTO') : 'tls';
$config['smtp_timeout'] = 10;
$config['mailtype']     = 'text';
$config['charset']      = 'utf-8';
$config['newline']      = "\r\n";
$config['crlf']         = "\r\n";
$config['wordwrap']     = TRUE;
