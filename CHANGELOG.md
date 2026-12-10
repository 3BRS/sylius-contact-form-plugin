# CHANGELOG

## v2.2.2 (2026-12-10)
- Show a contact form message in the account only to the customer who sent it
- Respond with 404 in the account when the contact form message does not exist

## v2.2.1 (2026-10-22)
- Load reCAPTCHA only when both `GOOGLE_RECAPTCHA_SITE_KEY` and `GOOGLE_RECAPTCHA_SECRET` are set
- *BC break: `GOOGLE_RECAPTCHA_SECRET=null` no longer disables reCAPTCHA verification, leave both keys empty instead*

## v2.2.0 (2026-10-06)
- Support for Sylius 2.3, Symfony 7.4 and 8
- *BC break: `getBlockPrefix()` of `ContactFormMessageType` and `ContactFormMessageAnswerType` declares the `string` return type*

## v2.1.0 (2026-04-10)
- Support for Sylius 2.1 and 2.2, Symfony 7.4
- Drop support for Sylius 2.0, Symfony 6.4

## v2.0.1 (2025-08-08)
- Remove not guaranteed support for Sylius 2.1
- Improve developer experience by `make` commands

## v2.0.0 (2025-06-07)
- Support for Sylius 2.0, Symfony ^7.1
- Drop support for Sylius 1.*, PHP 8.1

## v1.3.0 (2025-03-21)
- Support for Sylius 1.14
- Drop support for Sylius 1.12|1.13

## v1.2.1 (2025-03-05)
- Add Czech, Polish and French translations

## v1.2.0 (2025-02-05)
- Support for Sylius 1.12|1.13, Symfony ^6.0

## v1.1.0 (2025-02-05)
- Support for Sylius 1.11, Symfony ^5.4
- Drop support for PHP 7.*

## v1.0.0 (2021-11-29)

### Details

- Support for Sylius 1.8|1.9|1.10, Symfony ^4.4|^5.2, PHP ^7.3|^8.0
- Change namespace from `MangoSylius\SyliusContactFormPlugin` to `ThreeBRS\SyliusContactFormPlugin`
- Change table name from `mangoweb_contact_form` to `threebrs_sylius_contact_form`
- Change table name from `mangoweb_contact_form_message_answer` to `threebrs_sylius_contact_form_message_answer`
- Change config name from `mango_sylius_contact_form` to `three_brs_sylius_contact_form`
- *BC break: Version 1.0.0 is NOT compatible with previous versions due to namespace change*
