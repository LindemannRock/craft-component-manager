# Changelog

## [5.7.1](https://github.com/LindemannRock/craft-component-manager/compare/v5.7.0...v5.7.1) - 2026-06-18


### Fixed

* enforce CP permissions on unguarded controller actions ([6c80fe3](https://github.com/LindemannRock/craft-component-manager/commit/6c80fe3e124848dfe457aeb72efa808d7762c783))
* **i18n:** correct Swedish translation for 'Preview' ([0e312d5](https://github.com/LindemannRock/craft-component-manager/commit/0e312d572ffdb8c17dc1a605f78948c4559b452b))
* **i18n:** correct translations across multiple locales ([74477e5](https://github.com/LindemannRock/craft-component-manager/commit/74477e5cfb0e3697eba6e4d890b030e18c6ca470))

## [5.7.0](https://github.com/LindemannRock/craft-component-manager/compare/v5.6.0...v5.7.0) - 2026-06-07


### Added

* add act static analysis script for CI workflow ([1feff79](https://github.com/LindemannRock/craft-component-manager/commit/1feff798ec303953d0dd1b9be901c8c34832a677))
* **cli:** add HelpController for cli command assistance ([9d84be5](https://github.com/LindemannRock/craft-component-manager/commit/9d84be51554f46cdad973b9b58e6d4540c5cfd14))
* **i18n:** add new translation keys for settings and features ([2c45e4a](https://github.com/LindemannRock/craft-component-manager/commit/2c45e4a7fcf2e5362fd90b2ae0cca25c4fc213ba))
* **i18n:** add new translation keys for settings and features ([e62e70a](https://github.com/LindemannRock/craft-component-manager/commit/e62e70a9732005b5e0a0ed39f7f00b31be7a38d7))


### Fixed

* correct component not found exception message to use translation ([7907a3a](https://github.com/LindemannRock/craft-component-manager/commit/7907a3a20d158077132875cb40e8f0a916d4bae6))
* **i18n:** correct Portuguese confirmation messages for cache clearing ([b0c6273](https://github.com/LindemannRock/craft-component-manager/commit/b0c627329b3624e6efab67ab115f5e05ad3ab625))
* **i18n:** correct Portuguese translations for logs and settings ([8295265](https://github.com/LindemannRock/craft-component-manager/commit/82952659549efabe4727d18c58eba6b9536a55d9))
* **i18n:** correct punctuation in Japanese translation strings ([24e7fe1](https://github.com/LindemannRock/craft-component-manager/commit/24e7fe139350a7e4c157c37afd6fa06d96389f18))
* **settings:** correct error message for failed settings save ([edcc86e](https://github.com/LindemannRock/craft-component-manager/commit/edcc86ec8df478d0d2531769a3da4ca60c2994a1))

## [5.6.0](https://github.com/LindemannRock/craft-component-manager/compare/v5.5.2...v5.6.0) - 2026-05-21


### Added

* add issue templates for bug reports, feature requests, and questions ([3958b67](https://github.com/LindemannRock/craft-component-manager/commit/3958b67dc2bb9be8a290e761cbb73e7ef59b64a3))
* add pre-commit hook for ECS and PHPStan code quality checks ([d5a0907](https://github.com/LindemannRock/craft-component-manager/commit/d5a09078c97d43d0ffece57f0609400ae398467a))
* **i18n:** add translation issue template for reporting language problems ([bfa09b0](https://github.com/LindemannRock/craft-component-manager/commit/bfa09b0e88938a7057aef31e26b05085569b627f))

## [5.5.2](https://github.com/LindemannRock/craft-component-manager/compare/v5.5.1...v5.5.2) - 2026-05-06


### Bug Fixes

* apply config overrides through shared settings helper ([d348682](https://github.com/LindemannRock/craft-component-manager/commit/d348682dec34cd4b7ff3162903522a79957df0a5))
* drop PAT requirement for release-please — use built-in GITHUB_TOKEN ([dc76459](https://github.com/LindemannRock/craft-component-manager/commit/dc7645907aba75a7c4accd4c84e27d268f901bcd))
* update plugin name instructions in settings template ([478c6a9](https://github.com/LindemannRock/craft-component-manager/commit/478c6a941569cb0f6197d374bc24d21d32487f3e))

## [5.5.1](https://github.com/LindemannRock/craft-component-manager/compare/v5.5.0...v5.5.1) - 2026-04-05


### Bug Fixes

* read-only settings and localization support ([808985f](https://github.com/LindemannRock/craft-component-manager/commit/808985fe9f1aa09a0cc28a2dd0437fbb244dc46f))

## [5.5.0](https://github.com/LindemannRock/craft-component-manager/compare/v5.4.6...v5.5.0) - 2026-03-17


### Features

* **component-manager:** add install experience configuration ([3308997](https://github.com/LindemannRock/craft-component-manager/commit/330899775360fd7d3fba440fd1b4662a13a2a3ca))
* **icon:** replace existing icon with new SVG design ([f26b6a2](https://github.com/LindemannRock/craft-component-manager/commit/f26b6a2b9aa702858f106e355c32afbb39ea5b6c))


### Bug Fixes

* **settings:** add error handling for plugin settings fields ([66731f3](https://github.com/LindemannRock/craft-component-manager/commit/66731f33d40ea9b003a017fc1318d32c9b1b1aac))

## [5.4.6](https://github.com/LindemannRock/craft-component-manager/compare/v5.4.5...v5.4.6) - 2026-02-23


### Bug Fixes

* **ComponentManager:** update permission heading to use settings full name ([8adadc0](https://github.com/LindemannRock/craft-component-manager/commit/8adadc08c80ea4fa0cb0442710fd8d7977b988b2))
* **ComponentManager:** update setSettings method to no-op ([30bf35a](https://github.com/LindemannRock/craft-component-manager/commit/30bf35aafe81f2c568e17223f9df17577a40f55a))
* **SettingsController:** validate and sanitize settings section parameter ([68f645d](https://github.com/LindemannRock/craft-component-manager/commit/68f645de236cf5ed7b7653e70a8a094d884aa7d0))


### Miscellaneous Chores

* add .gitattributes with export-ignore for Packagist distribution ([e0303bf](https://github.com/LindemannRock/craft-component-manager/commit/e0303bf3d3e2018a204e02678aca16b931c83ea0))
* switch to Craft License for commercial release ([5120000](https://github.com/LindemannRock/craft-component-manager/commit/5120000e45690e98459d5c10084635b65f9ef847))

## [5.4.5](https://github.com/LindemannRock/craft-component-manager/compare/v5.4.4...v5.4.5) - 2026-02-05


### Bug Fixes

* update log permission label for clarity ([49403df](https://github.com/LindemannRock/craft-component-manager/commit/49403dfaec93ae9c2d148f279b166eaa2f589be5))
* update log permissions for clarity and structure ([1f001bb](https://github.com/LindemannRock/craft-component-manager/commit/1f001bb09ba961090dde16d0fe7628e28125d0bc))

## [5.4.4](https://github.com/LindemannRock/craft-component-manager/compare/v5.4.3...v5.4.4) - 2026-01-26


### Bug Fixes

* use registerTwigExtension for proper Twig loading order ([a485bc6](https://github.com/LindemannRock/craft-component-manager/commit/a485bc6b65a868d54f3eb72d40624390ff8b6e2b))

## [5.4.3](https://github.com/LindemannRock/craft-component-manager/compare/v5.4.2...v5.4.3) - 2026-01-16


### Bug Fixes

* update PluginHelper bootstrap to include download permissions for logging ([d872122](https://github.com/LindemannRock/craft-component-manager/commit/d87212262a7ade5a611b222e5828a56fa7f197e7))

## [5.4.2](https://github.com/LindemannRock/craft-component-manager/compare/v5.4.1...v5.4.2) - 2026-01-11


### Bug Fixes

* update plugin name retrieval in logging configuration ([a0f220c](https://github.com/LindemannRock/craft-component-manager/commit/a0f220cafbea10e9adca76180f83a693face656f))

## [5.4.1](https://github.com/LindemannRock/craft-component-manager/compare/v5.4.0...v5.4.1) - 2026-01-08


### Bug Fixes

* update success message for settings save action ([d0d3f0d](https://github.com/LindemannRock/craft-component-manager/commit/d0d3f0d59b0580b0ed56c18178fbf289df0c3c8b))

## [5.4.0](https://github.com/LindemannRock/craft-component-manager/compare/v5.3.0...v5.4.0) - 2026-01-06


### Features

* migrate to shared base plugin ([97d3085](https://github.com/LindemannRock/craft-component-manager/commit/97d3085f96c4e694e170d2ff93893d888a000bd2))

## [5.3.0](https://github.com/LindemannRock/craft-component-manager/compare/v5.2.0...v5.3.0) - 2025-12-04


### Features

* Add Info Box Component template with icon support ([a227b3f](https://github.com/LindemannRock/craft-component-manager/commit/a227b3f11e46736290e455bf128d4cf531ff37d6))
* Add PHPStan and EasyCodingStandard configurations; refactor code for consistency ([628200c](https://github.com/LindemannRock/craft-component-manager/commit/628200cb8d5c0df72f5bc710f8f45610d3668ef9))
* Enhance Component and ComponentQuery classes with additional properties and documentation ([93156b6](https://github.com/LindemannRock/craft-component-manager/commit/93156b67097805e108b3c4816f4c5989de5376ab))


### Bug Fixes

* Allow nullable parameters for defineSources and defineActions methods in Component class ([dae44bd](https://github.com/LindemannRock/craft-component-manager/commit/dae44bd4f56bf2dde7a094e6aabde511ed63b68a))


### Miscellaneous Chores

* Add [@since](https://github.com/since) 1.0.0 annotation to multiple files for versioning clarity ([29fff68](https://github.com/LindemannRock/craft-component-manager/commit/29fff6809d1afa4e3e58f20d8ef511974cd4a563))

## [5.2.0](https://github.com/LindemannRock/craft-component-manager/compare/v5.1.0...v5.2.0) - 2025-11-14


### Features

* Add MIT License file to the project ([8f9cb29](https://github.com/LindemannRock/craft-component-manager/commit/8f9cb29da45c7ad62445c53a08467bf790415e6e))
* Add Twig extension for plugin name helpers and enhance settings model with display name methods ([fdc31e7](https://github.com/LindemannRock/craft-component-manager/commit/fdc31e798148b31d55425635df25877ac8e8e9ca))

## [5.1.0](https://github.com/LindemannRock/craft-component-manager/compare/v5.0.0...v5.1.0) - 2025-11-07


### Features

* Add interface settings page and logging options ([f115ddb](https://github.com/LindemannRock/craft-component-manager/commit/f115ddb9bacce43922b57c3d96ddcfb5fb4c41aa))
* Integrate logging functionality and update README with logging details ([2c29313](https://github.com/LindemannRock/craft-component-manager/commit/2c29313dea9058fb1498dad3d80cf68851f20b5f))


### Bug Fixes

* Enhance logging capabilities and update documentation for logging configuration ([5bf7190](https://github.com/LindemannRock/craft-component-manager/commit/5bf7190e623c000ca9ed50b78639e7e7d112a325))

## [5.0.0](https://github.com/LindemannRock/craft-component-manager/compare/v1.2.1...v5.0.0) - 2025-10-20


### Miscellaneous Chores

* bump version scheme to match Craft 5 ([c42a566](https://github.com/LindemannRock/craft-component-manager/commit/c42a566c6ce88cae9b2ce5278b4411fee6b870c8))

## [1.2.1](https://github.com/LindemannRock/craft-component-manager/compare/v1.2.0...v1.2.1) - 2025-10-16


### Bug Fixes

* add table existence checks before loading settings and categories ([c1869e8](https://github.com/LindemannRock/craft-component-manager/commit/c1869e8eb910c13f6e4c8d2477beec449d97884b))
* update installation instructions for Composer and DDEV ([948d318](https://github.com/LindemannRock/craft-component-manager/commit/948d318de2691c92b73f5928d27f041b968b2895))

## [1.2.0](https://github.com/LindemannRock/craft-component-manager/compare/v1.1.2...v1.2.0) - 2025-10-16


### Features

* rename plugin from Twig Component Manager to Component Manager ([5186b96](https://github.com/LindemannRock/craft-component-manager/commit/5186b960b65119c75d08965c2f4d7f97165c2c1a))

## [1.1.2](https://github.com/LindemannRock/craft-component-manager/compare/v1.1.1...v1.1.2) - 2025-09-24


### Bug Fixes

* update repository references and paths in README and composer.json ([3822a56](https://github.com/LindemannRock/craft-component-manager/commit/3822a5605c972ac50351e66fff1bd84f99778a03))

## [1.1.1](https://github.com/LindemannRock/component-manager/compare/v1.1.0...v1.1.1) - 2025-09-15


### Bug Fixes

* update copyright notice and format in LICENSE file ([7f68bec](https://github.com/LindemannRock/component-manager/commit/7f68bec40bae681a23ffb9091f86caf8283e012c))

## [1.1.0](https://github.com/LindemannRock/component-manager/compare/v1.0.1...v1.1.0) - 2025-09-14


### Features

* add plugin credit component and integrate it into settings and documentation templates ([dee7562](https://github.com/LindemannRock/component-manager/commit/dee7562b7e89510ec0383be27d05a4d872a45bec))

## [1.0.1](https://github.com/LindemannRock/component-manager/compare/v1.0.0...v1.0.1) - 2025-09-10


### Bug Fixes

* update requirements in README for clarity ([27495a4](https://github.com/LindemannRock/component-manager/commit/27495a477ed2868a40d969da02a370ebbead44f6))

## 1.0.0 - 2025-09-02


### Features

* initial Component Manager plugin implementation ([b0c7413](https://github.com/LindemannRock/component-manager/commit/b0c7413de34068de7d464c84316c4d15a85c406f))
