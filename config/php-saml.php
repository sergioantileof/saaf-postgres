<?php
return [
    'strict' => true,
    'debug'  => true,
    'baseurl' => 'https://k-leuqa.grupodigitalbank.com/',
    'sp' => [
        'entityId' => 'https://k-leuqa.grupodigitalbank.com/saml/metadata',
        'assertionConsumerService' => [
            'url' => 'https://k-leuqa.grupodigitalbank.com/saml/acs',
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
        ],
        'singleLogoutService' => [
            'url' => 'https://k-leuqa.grupodigitalbank.com/saml/sls',
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        ],
        'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
        //'x509cert'   => trim(file_get_contents('/etc/saml/sp.crt')),
        //'privateKey' => trim(file_get_contents('/etc/saml/sp.key')),
    ],
    'idp' => [
            'entityId' => '03c12983-7bf6-4a67-97e2-da24ccfd49f2/',
            'singleSignOnService' => [
                'url' => 'https://login.microsoftonline.com/03c12983-7bf6-4a67-97e2-da24ccfd49f2/saml2'
            ],
            'singleLogoutService' => [
                'url' => 'https://login.microsoftonline.com/03c12983-7bf6-4a67-97e2-da24ccfd49f2/saml2'
            ],
            //'x509cert' => trim(file_get_contents('/etc/saml/azure_idp.pem')),
        ],

    'security' => [
        'authnRequestsSigned'  => true,   // ya tienes sp.crt/sp.key
        'wantAssertionsSigned' => true,   // Azure firma la assertion
        'wantMessagesSigned'   => true,   // y/o la response
        'signatureAlgorithm'   => 'http://www.w3.org/2001/04/xmldsig-more#rsa-sha256',
        'digestAlgorithm'      => 'http://www.w3.org/2001/04/xmlenc#sha256',
    ],
];