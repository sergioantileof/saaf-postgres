<?php

return [
    'strict' => true,

    // Enable debug mode (to print errors)
    'debug' => false,

    // Service Provider settings
    'sp' => [
        'entityId' => 'http://localhost:8000',
        'assertionConsumerService' => [
                    'url' => 'http://localhost:8000/saml/acs',
                    'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
                ],

        'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
        'x509cert' => '<cert.pem contents here>',
        'privateKey' => '<key.pem contents here>',
    ],

    // IdP settings
    'idp' => [
        'entityId' => '<provided by IdP>',
        'singleSignOnService' => [
                'url' => '<provided by IdP>',
                'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            ],
        'x509cert' => '<provided by IdP>',
    ],

    'security' => [
        'authnRequestsSigned' => true,
        'allowRepeatAttributeName' => true,
    ],
];