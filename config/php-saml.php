<?php

return [
  'strict' => true,
  'debug'  => true,

  // Evita reconstrucciones http:puerto detrás de proxy/ALB
  'baseurl' => 'https://k-leuqa.grupodigitalbank.com',

  'sp' => [
    'entityId' => 'https://k-leuqa.grupodigitalbank.com/saml/metadata',
    'assertionConsumerService' => [
      'url'     => 'https://k-leuqa.grupodigitalbank.com/saml/acs',
      'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
    ],
    'singleLogoutService' => [
      'url'     => 'https://k-leuqa.grupodigitalbank.com/saml/sls',
      'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
    ],
    // Firmas del SP (lee desde /etc/saml)
    'x509cert'   => (file_exists('/etc/saml/sp.crt')) ? trim(file_get_contents('/etc/saml/sp.crt')) : NULL,
    'privateKey' => (file_exists('/etc/saml/sp.key')) ? trim(file_get_contents('/etc/saml/sp.key')) : NULL,
  ],

  'idp' => [
    'entityId' => 'https://sts.windows.net/03c12983-7bf6-4a67-97e2-da24ccfd49f2/',
    'singleSignOnService' => [
      'url' => 'https://login.microsoftonline.com/03c12983-7bf6-4a67-97e2-da24ccfd49f2/saml2',
    ],
    'singleLogoutService' => [
      'url' => 'https://login.microsoftonline.com/03c12983-7bf6-4a67-97e2-da24ccfd49f2/saml2',
    ],
    'x509cert' => (file_exists('/etc/saml/azure_idp.pem')) ? trim(file_get_contents('/etc/saml/azure_idp.pem')) : NULL,
  ],

  'security' => [
    'authnRequestsSigned'  => true,
    'wantAssertionsSigned' => true,
    'wantMessagesSigned'   => true,
    'signatureAlgorithm'   => 'http://www.w3.org/2001/04/xmldsig-more#rsa-sha256',
    'digestAlgorithm'      => 'http://www.w3.org/2001/04/xmlenc#sha256',
  ],
];
