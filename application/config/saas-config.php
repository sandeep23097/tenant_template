<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

$config['saas_enabled'] = true;
$config['tenant_id'] = getenv('TENANT_ID') ?: '';
