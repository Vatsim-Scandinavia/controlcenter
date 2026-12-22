# Changelog

> [!IMPORTANT]
> Before upgrading, read the [Upgrading guide](https://docs.vatsca.org/controlcenter/latest/upgrade/) for the manual steps and breaking changes that apply to your version.

## [7.5.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.4.3...v7.5.0) (2026-12-22)


### Features

* **activity:** count activity only in areas where it counts ([#1798](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1798)) ([d9eb6cb](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d9eb6cb4102be5260af940cc4a16894b9071e2ca))
* **activity:** give Visitors activity in their endorsed areas ([#1802](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1802)) ([374ee31](https://github.com/Vatsim-Scandinavia/controlcenter/commit/374ee31977ac5cb56b94f58818361b3aa9e62f7f))
* **activity:** require Visitors to be ATC active to control and book ([c034a66](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c034a660b408bacaf3fa37cb4d90d63867236ca4))
* **division-api:** sync only Visitors who are ATC active ([a82e7b8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a82e7b8d40eb5abd73bcae203b083d52f23b2732))
* **feedback:** only accept controllers allowed to control online ([9656aeb](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9656aeb9aeb9ae9e92460412824894b64b4b947a))


### Bug Fixes

* **activity:** judge only counted activity in the nightly jobs ([#1801](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1801)) ([299b234](https://github.com/Vatsim-Scandinavia/controlcenter/commit/299b23430dff6222e5f15ca4730c906f69486509))
* **bookings:** offer positions only in areas where activity counts ([#1800](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1800)) ([4ac05aa](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4ac05aa0961d0cd433f44f79bb5a7bfd4f3871ed))

## [7.4.3](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.4.2...v7.4.3) (2026-12-17)


### Bug Fixes

* **notifications:** send staff alerts as BCC to keep addresses private ([#1778](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1778)) ([51fd29d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/51fd29d2f1abb331bb411762ff33a79476cf6db2)), refs [#1777](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1777)
* **oauth:** keep tokens on temp refresh failures and honor Retry-After ([#1776](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1776)) ([1615699](https://github.com/Vatsim-Scandinavia/controlcenter/commit/161569953adae248a0aa92ff563f7fb97050d0d7))


### Miscellaneous Chores

* **deps:** update dependency @vitejs/plugin-vue to v6.1.1 ([#1781](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1781)) ([f922c33](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f922c3382752c84c8ed27f4a71d18dc5557acfe3))
* **deps:** update dependency guzzlehttp/guzzle to v7.19.1 ([#1782](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1782)) ([338892a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/338892a179246993cebe335e7c94a041ca0c82a6))
* **deps:** update dependency larastan/larastan to v3.16.0 ([#1783](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1783)) ([5a306e6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5a306e6669e8aa03247f0c4a7efb92cf5dcff802))
* **deps:** update dependency laravel/boost to v2.11.1 ([#1784](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1784)) ([de4a26f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/de4a26f1c59e6bdd059795cdad5abf639ddcaa0a))
* **deps:** update dependency laravel/framework to v13.48.0 ([#1785](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1785)) ([b65d880](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b65d8808f239c4f8ce79f3939246b94a981bbc9a))
* **deps:** update dependency laravel/pint to v1.33.0 ([#1787](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1787)) ([7043a48](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7043a487b167f3a69b6cec2cb0814152010d43fd))
* **deps:** update dependency laravel/sail to v1.72.0 ([#1788](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1788)) ([24c04c8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/24c04c8b32992049493963fcb64dcf49c32d176d))
* **deps:** update dependency league/commonmark to v2.10.14 ([#1786](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1786)) ([b653a5a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b653a5a887b7f5e0f71b9ff90997c05f671eaf9b))
* **deps:** update dependency spatie/laravel-activitylog to v5.1.8 ([#1774](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1774)) ([6b8cc53](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6b8cc53f77777fd123a5d21a51e8b894241874a2))
* **deps:** update dependency vite to v8.4.4 ([#1775](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1775)) ([bf155c0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bf155c001db8280c92f4c5070bac403fd426e9ef))
* **deps:** update dependency vue to v3.5.47 ([#1780](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1780)) ([1e70331](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1e70331064fdf366020503aff089297c97bf61ab))

## [7.4.2](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.4.1...v7.4.2) (2026-12-16)


### Bug Fixes

* **training:** accept valid .txt attachments with alternative MIME types ([#1768](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1768)) ([38a4d2a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/38a4d2a41f7b4949f42b13423a0a8342c26486d2))
* **training:** send interest reminder again ([#1770](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1770)) ([db4c1ea](https://github.com/Vatsim-Scandinavia/controlcenter/commit/db4c1eaedbea60354dbb76f5ba1e6a2bec1043ec))


### Miscellaneous Chores

* **deps:** update dependency chart.js to v4.6.3 ([#1766](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1766)) ([058473c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/058473c9b892f3a6c2b52ffb08ed577af31f50c4))
* **deps:** update dependency laravel/tinker to v3.2.0 ([#1751](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1751)) ([5935d1e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5935d1ebe06161c2ea2f3f90d4fc37114c368b27))
* **deps:** update dependency league/commonmark to v2.10.13 ([#1767](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1767)) ([dbb6f94](https://github.com/Vatsim-Scandinavia/controlcenter/commit/dbb6f94a269173f6f4eed13cfca54ef8b60650aa))
* **deps:** update dependency livewire/livewire to v4.4.13 ([#1772](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1772)) ([45c4cb3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/45c4cb34292bd8b458940e5ade50420d357e2fa5))
* **deps:** update dependency pdm to v2.29.8 ([#1773](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1773)) ([4d01be2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4d01be22a97241e873f8cfcbb7282b7cdb9cb3ad))
* **deps:** update dependency sentry/sentry-laravel to v4.31.0 ([#1753](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1753)) ([dae670b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/dae670b800b732c419645c219baae67933c206c5))
* **deps:** update dependency spatie/laravel-ignition to v2.13.0 ([#1754](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1754)) ([da890f0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/da890f05e7d5eb5dd24960ff57aab9db7cae2439))
* **deps:** update dependency vite to v8.4.2 ([#1755](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1755)) ([7c8ff6e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7c8ff6ea291f77fb2d237b03572e5dca2a4eefcc))
* **deps:** update mlocati/php-extension-installer docker tag to v2.13.4 ([#1757](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1757)) ([6d12596](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6d125962cfc2034984cf9c46b3f4bfb12995c1ae))
* **mise:** use env._ instead of deprecated env.mise ([#1771](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1771)) ([8cb4541](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8cb4541f95b1631e0403277829133fec989df12b))

## [7.4.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.4.0...v7.4.1) (2026-11-28)


### Bug Fixes

* **roles:** revoke mentor locally when the division API has no record ([#1747](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1747)) ([e34b7d0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e34b7d071774d810c71b7f7497ec5a9c661562c3))


### Miscellaneous Chores

* **deps:** update dependency chart.js to v4.6.2 ([#1732](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1732)) ([51d8d39](https://github.com/Vatsim-Scandinavia/controlcenter/commit/51d8d3975240373d8c4ef984d8dfdfb09e100e33))
* **deps:** update dependency core-js to v3.51.0 ([#1743](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1743)) ([d2f9724](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d2f9724780da3299bc4fb88901b6cc2fd78f568c))
* **deps:** update dependency guzzlehttp/guzzle to v7.17.0 ([#1745](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1745)) ([45021b8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/45021b8a2f677e3ae15a509e894ddadb9965a36c))
* **deps:** update dependency hisorange/browser-detect to v5.1.0 ([#1746](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1746)) ([974d2a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/974d2a485054613b6f405c6c177ea8a7e10a772d))
* **deps:** update dependency larastan/larastan to v3.15.0 ([#1749](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1749)) ([8e7f0d3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8e7f0d38dcf8d28cd856a8a640ed94c3d22e87e1))
* **deps:** update dependency laravel/framework to v13.44.1 ([#1750](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1750)) ([9a10cbb](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9a10cbb81d8a0d6d78761d67732f783f395ce14d))
* **deps:** update dependency league/commonmark to v2.10.10 ([#1744](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1744)) ([d39cb90](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d39cb90e876bbe8b885df6bea1a85a5ae427be39))
* **deps:** update dependency livewire/livewire to v4.4.10 ([#1742](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1742)) ([5a3f084](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5a3f0843c405c3c556b91651aa1743a8d071bbfb))
* **deps:** update dependency nunomaduro/collision to v8.9.6 ([#1727](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1727)) ([cd13b04](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cd13b0412401c7724a0a1255e2d35aed7849ded3))

## [7.4.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.3.0...v7.4.0) (2026-11-24)


### Features

* show booked training sessions to mentors ([#1607](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1607)) ([cf6ee63](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cf6ee633896105f4070fcde3cf2f9d7ebd43ee53))


### Bug Fixes

* **logs:** pass force flag to scheduled activitylog clean ([#1722](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1722)) ([e0fce59](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e0fce599afda5d9707666eee6c9835696fa1fa82))


### Miscellaneous Chores

* **deps:** update dependency @vitejs/plugin-vue to v6.0.11 ([#1723](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1723)) ([c1a8610](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c1a86100933e68ba9b90f42e4bbbc5b38a8d054a))
* **deps:** update dependency barryvdh/laravel-ide-helper to v3.8.0 ([#1730](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1730)) ([b444e9f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b444e9f9f163c5965d1f3e17e79eaaad3a801d59))
* **deps:** update dependency bootstrap to v5.3.9 ([#1724](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1724)) ([dfe46ad](https://github.com/Vatsim-Scandinavia/controlcenter/commit/dfe46adfc1b8d74364fcb772e7fe4b300bafbd3e))
* **deps:** update dependency bootstrap-table to v1.28.0 ([#1731](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1731)) ([4f9b43d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4f9b43d7d0387d549fcb64d5c7af96aa022b8215))
* **deps:** update dependency chartjs-plugin-autocolors to ^0.5.0 ([#1693](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1693)) ([0982cf3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0982cf37f571706ec6059062887c67c6367cb819))
* **deps:** update dependency chartjs-plugin-autocolors to v0.5.2 ([#1725](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1725)) ([5c2e906](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5c2e906ef185502c34f08c34073fe5ed9e2dcaee))
* **deps:** update dependency fruitcake/laravel-debugbar to v4.4.5 ([#1714](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1714)) ([6db7dea](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6db7deaac3a0524434ccf81c8aacb4d851c05a36))
* **deps:** update dependency laravel-vite-plugin to v3.2.1 ([#1715](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1715)) ([8cd8e93](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8cd8e93aac8a77c3c73aadb934b8f29e6e5407da))
* **deps:** update dependency laravel/boost to v2.10.4 ([#1704](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1704)) ([cd7be4e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cd7be4e61184603ea1151f6bc19cb0f1826dcc4b))
* **deps:** update dependency laravel/framework to v13.40.0 [security] ([#1720](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1720)) ([21a0be7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/21a0be75adaa3d49087ec4370b1c0f27aa13d481))
* **deps:** update dependency laravel/pint to v1.32.3 ([#1726](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1726)) ([7657330](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7657330093c94e9945106639b8cde5394efb100d))
* **deps:** update dependency laravel/sail to v1.71.0 ([#1684](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1684)) ([cebf3da](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cebf3dab30f4deb81bc748eeb071155c223bbb17))
* **deps:** update dependency league/commonmark to v2.10.7 ([#1716](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1716)) ([b8dad5b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b8dad5bcafe59ac42576b1edcb236fa3e4b2d454))
* **deps:** update dependency livewire/livewire to v4.4.8 [security] ([#1706](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1706)) ([bbab140](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bbab140e3a60117b649c06b71d3abfb54cfa2006))
* **deps:** update dependency pdm to v2.29.7 ([#1717](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1717)) ([6cc5843](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6cc5843e8b804cb8d35fe622a944f2621732cd12))
* **deps:** update dependency phpunit/phpunit to v13.4.6 ([#1694](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1694)) ([5f7ad13](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5f7ad1353918a4de5dcfe89c4fb68cb822d92205))
* **deps:** update dependency phpunit/phpunit to v13.4.8 ([#1728](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1728)) ([9e2f00f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9e2f00fab7db52c6214cc95015951db188daa070))
* **deps:** update dependency sass to v1.108.1 ([#1695](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1695)) ([0ad6fbe](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0ad6fbe40fdcb1cfa4e567b6a39b52332fff67f4))
* **deps:** update dependency sass to v1.108.2 ([#1729](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1729)) ([07360c3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/07360c3e9f8d751d884b3a1fa6e7b5dd5b6a69cf))
* **deps:** update dependency spatie/laravel-activitylog to v5.1.5 ([#1718](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1718)) ([a14dcf1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a14dcf1175bffd72e2b3be581dd90b79b1c22dc3))
* **deps:** update dependency vite to v8.3.8 ([#1719](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1719)) ([be62eaa](https://github.com/Vatsim-Scandinavia/controlcenter/commit/be62eaa5b0700c5a390178f9936d159c33d1bdc0))
* **deps:** update dependency vue to v3.5.45 ([#1691](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1691)) ([7cd798e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7cd798efb01f208c5b840223c06356cf5e9b9e67))
* **deps:** update dependency vue to v3.5.46 ([#1733](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1733)) ([f4d927c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f4d927c94e3c23eff38879337df188d7e3a58ee2))
* **deps:** update mysql dev docker tag to v26 ([#1649](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1649)) ([340cb34](https://github.com/Vatsim-Scandinavia/controlcenter/commit/340cb34b9bd4ea9b9a48d53ae7b5d6aae750252c))
* **deps:** update mysql docker tag to v26 ([340cb34](https://github.com/Vatsim-Scandinavia/controlcenter/commit/340cb34b9bd4ea9b9a48d53ae7b5d6aae750252c))

## [7.3.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.2.2...v7.3.0) (2026-11-07)


### Features

* **endorsements:** add solo endorsement day counter ([#1654](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1654)) ([571d6c5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/571d6c58fddb825c0c48bcf370c7a4cc04a14e08))


### Bug Fixes

* allow event staff to bulk book ([7aa6538](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7aa65384544dc8c6503996a4e49239b8c7f93e78))


### Miscellaneous Chores

* **deps:** update dependency @vitejs/plugin-vue to v6.0.10 ([#1701](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1701)) ([c40c54c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c40c54cc2d03213339b880a64e4014df832046d8))
* **deps:** update dependency vite to v8.3.3 [security] ([#1699](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1699)) ([b067dbf](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b067dbfa5369197491e94f1d5ac004e1ab946d71))

## [7.2.2](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.2.1...v7.2.2) (2026-10-21)


### Bug Fixes

* **deps:** update docker.io/library/php docker tag to v8.5.12 ([#1692](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1692)) ([6f0d8c1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6f0d8c16c68715f5f8fecc0abc73d67b6246019e))
* **seeder:** avoid multiple open trainings per student ([#1653](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1653)) ([b83d9c0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b83d9c0772a9356dbf16ba0daa6f16518a20dbcb))

## [7.2.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.2.0...v7.2.1) (2026-10-02)


### Bug Fixes

* **api:** prevent crash on VATSIM Booking API errors ([#1675](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1675)) ([5cee56f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5cee56f65f391e3ed50356f9840e4d704978a07f))


### Miscellaneous Chores

* **deps:** update dependency @vitejs/plugin-vue to v6.0.9 ([#1678](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1678)) ([8b2fb07](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8b2fb07b3803cc84f9d08032b86a473ecaecee1b))
* **deps:** update dependency fruitcake/laravel-debugbar to v4.4.4 ([#1658](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1658)) ([50aaacd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/50aaacd72e2396617286ef8bd9481bbb47f0be59))
* **deps:** update dependency larastan/larastan to v3.12.2 ([#1660](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1660)) ([3545ca1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3545ca16cce5e5854816c48b99e0e0d0d09b0348))
* **deps:** update dependency laravel/boost to v2.10.1 ([#1623](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1623)) ([be74aaf](https://github.com/Vatsim-Scandinavia/controlcenter/commit/be74aafc520edba255fac52776332bdecd830cee))
* **deps:** update dependency laravel/framework to v13.30.0 [security] ([#1677](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1677)) ([4553050](https://github.com/Vatsim-Scandinavia/controlcenter/commit/455305086e78d9d72e64d330f4ad13e68c2ca8ca))
* **deps:** update dependency laravel/framework to v13.34.0 ([#1659](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1659)) ([444131a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/444131ab9f8f104269ce7153bf3cf2f6ad4df0ea))
* **deps:** update dependency laravel/pint to v1.32.1 ([#1683](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1683)) ([366d2e6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/366d2e6b2dd44b6ccb20c0cc9f4fe8f0cf5412af))
* **deps:** update dependency league/commonmark to v2.10.2 [security] ([#1679](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1679)) ([a6c4cf3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a6c4cf3389a76a25cd51031065e5ebda38f34ae1))
* **deps:** update dependency league/commonmark to v2.10.3 ([#1681](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1681)) ([3811249](https://github.com/Vatsim-Scandinavia/controlcenter/commit/38112496d1668d367f2ab07e198849d6aa62d58f))
* **deps:** update dependency league/oauth2-client to v2.9.1 ([#1682](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1682)) ([6324a79](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6324a7919f5a48cb67c51380ab95858e5a31af24))
* **deps:** update dependency livewire/livewire to v4.4.7 ([#1656](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1656)) ([7fe00b9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7fe00b975e5f4cf764a3c7077e735b8ac619fedf))
* **deps:** update dependency moment to v2.31.0 [security] ([#1680](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1680)) ([71cb59b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/71cb59b8bdccf4ae364ff4a928e2bace6506fa7a))
* **deps:** update dependency pdm to v2.29.2 ([#1688](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1688)) ([a9c22b4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a9c22b45ff80fe1351648ece0db7a51623c7358a))
* **deps:** update dependency sentry/sentry-laravel to v4.28.0 ([#1685](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1685)) ([26b3b41](https://github.com/Vatsim-Scandinavia/controlcenter/commit/26b3b418d4ab6b614b99019bdadcfa60ee3b13b1))
* **deps:** update dependency spatie/laravel-activitylog to v5.1.1 ([#1689](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1689)) ([ae8a4ee](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ae8a4eec061d5bcc8179bf6f5bdd28bca691720a))
* **deps:** update dependency vite to v8.3.2 ([#1686](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1686)) ([010a9dc](https://github.com/Vatsim-Scandinavia/controlcenter/commit/010a9dcfd031aaf5b4bae8358a1d16e4dd56a207))
* **deps:** update docker.io/library/php docker tag to v8.5.10 ([#1657](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1657)) ([2849203](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2849203963b7b73f1f0939df59331e43c7bdf377))
* **deps:** update node.js to v24.21.0 ([#1643](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1643)) ([448abf5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/448abf5c3656677140c6fbfbd9744f19924f3b4f))

## [7.2.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.1.1...v7.2.0) (2026-09-16)


### Features

* **feedback:** specify an area when there's no specific controller ([#1668](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1668)) ([65480a9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/65480a94d80d49bd98cec360d1e7488d0a82506c))


### Bug Fixes

* **bookings:** allow mentors to use the training tag ([#1670](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1670)) ([cf12be2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cf12be2ff446d16a302d3296c14fc261342fb74d))
* **security:** escape flash messages and user-written comments ([#1663](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1663)) ([2118681](https://github.com/Vatsim-Scandinavia/controlcenter/commit/211868104685e827501688555611bc3361ce3476))

## [7.1.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.1.0...v7.1.1) (2026-08-31)


### Bug Fixes

* **api:** document the real /positions response schema ([#1650](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1650)) ([96fa2ca](https://github.com/Vatsim-Scandinavia/controlcenter/commit/96fa2ca7f8b59853459f7519212d216f055b6ec8))
* **ui:** unify page filter pills into shared components across pages ([#1652](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1652)) ([8423415](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8423415b3179bc8e63e1f44541567634ea7d39c3))

## [7.1.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.0.1...v7.1.0) (2026-08-31)


### Features

* **training:** mark a whole training as completed through button dropdown ([#1646](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1646)) ([4c36d8e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4c36d8edb744da6880914a6d53ab68d770f4a7e3))
* **training:** sign off a training one VATSIM rating part at a time ([#1645](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1645)) ([3f37a65](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3f37a65185d077b323ae831fd700ac419befd60e))


### Bug Fixes

* **training:** show user action icons on smaller screens ([#1633](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1633)) ([8038ec5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8038ec5452f81e1d12de251f9a9e81b505a6baaf))


### Miscellaneous Chores

* **deps:** update dependency fruitcake/laravel-debugbar to v4.4.2 ([#1625](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1625)) ([af140fd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/af140fd12d64e8d2c7571c9ab5fe2c095144399b))
* **deps:** update dependency laravel/sail to v1.67.0 ([#1618](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1618)) ([4c72fc8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4c72fc85f795cdd3339dce8bf59b792c22cca417))
* **deps:** update dependency sass to v1.103.1 ([#1642](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1642)) ([1ab10d7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1ab10d7717aa4f0bad0ff219996ec9d5a6190229))
* **deps:** update dependency vue to v3.5.42 ([#1641](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1641)) ([e827472](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e8274727a796c139e67c5d33231a9b75c5182094))
* **deps:** update ghcr.io/vatsim-scandinavia/control-center docker tag to v7 ([#1644](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1644)) ([2b82f97](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2b82f9777f366795c498bf835b74ae5153ec179c))

## [7.0.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v7.0.0...v7.0.1) (2026-08-29)


### ⚠ BREAKING CHANGES

* **api:** v7 introduced new roles, using identifiers instead of display names, which means any API consumer needs to update how users are fetched.

### Bug Fixes

* **api:** report globally scoped roles on the users endpoint ([#1638](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1638)) ([7b29925](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7b29925220826076818eb94317dacdd8e6ea5d68))
* **division-api:** say what actually went wrong when a call fails ([d7d401f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d7d401fb87115a651cd7a8976797847a35e8f359))
* **division-api:** treat an unreachable API as a failed call ([c0f544f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c0f544ffd42509d46e7896cd2aaba2ab881526f7))
* **division-api:** warn when an enabled API falls back to no-op ([f4be152](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f4be152735d0a2a68beefd09dd1977822945d6a5))


### Miscellaneous Chores

* **deps:** update dependency guzzlehttp/guzzle to v7.15.5 ([#1637](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1637)) ([5cd86b7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5cd86b73d17ac05eb4597e99de3f502a8ef0e44d))
* **deps:** update dependency laravel/framework to v13.29.0 ([#1627](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1627)) ([0f25446](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0f25446b200c3851e73f45e86dd8d9d10e5baaf4))
* **deps:** update dependency livewire/livewire to v4.4.2 ([#1592](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1592)) ([5b099d0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5b099d0a1c2267e4753d7c2bcedf44e1dd98a0b1))
* **deps:** update dependency mockery/mockery to v1.6.15 ([#1612](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1612)) ([065da7d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/065da7d9b13e2fe9fbd871804a1499fda00ae0d1))
* **deps:** update dependency pdm to v2.29.0 ([#1543](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1543)) ([5cba28d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5cba28da02eb8bdabc5a0515533c74eb78918810))
* **deps:** update dependency phpunit/phpunit to v13.3.2 ([#1640](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1640)) ([b140bf5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b140bf583332844a3b5582de781e7d89285c0ed8))
* **deps:** update dependency vite to v8.2.2 ([#1626](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1626)) ([689e040](https://github.com/Vatsim-Scandinavia/controlcenter/commit/689e04023144314bab2438febb678989590a8152))

## [7.0.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.4.3...v7.0.0) (2026-08-24)


### ⚠ BREAKING CHANGES

* **core**: require PHP 8.4+ due to improved activity logs
* **core**: transition to granular configuration-based roles and permissions
* **deps:** upgrade laravel/framework to v13 and PHP >=8.3
* **clean**: remove unused laravel/ui
* **themes:** remove vite theme variables support ([#1369](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1369))


### Features

* **feedback:** pagination, improved filters & faster performance ([0c71194](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0c71194106c01fbf9e9a9fb97bad697a25b798e3))
* **roles:** matrix-driven role-grant authority ([f1f1216](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f1f12161babb87f61c3df74306fb3796a3bc1d23))
* **roles:** replace access matrix with UserRoles component ([d0c9f01](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d0c9f01466b74ee98e14887b913520f31d9d3647))
* **user:** move recent connections & activity graph to second column ([cd38609](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cd386090e6c3741df3405115e687868d6929938e))
* **feedback:** enable editing of feedback controller and position ([#1427](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1427)) ([0ba1b37](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0ba1b37892df61a8e60fd0e4b967a97c5688231b))
* **feedback:** record edits in the activity log, shown as names ([db49754](https://github.com/Vatsim-Scandinavia/controlcenter/commit/db49754e6db1a2ad45465ac40d935cdc3b7bb90a))
* **logs:** let each model describe how its own log entries are shown ([f6bb126](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f6bb1266000d0efb899cba11fa5ff3bba986dc39))
* **roles:** add dedicated training staff role to remove vagueness ([daefb79](https://github.com/Vatsim-Scandinavia/controlcenter/commit/daefb792d933de5be5ba1dfdae0f05fe14e443b7))
* **roles:** add simplified dedicated staff role ([a0d2645](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a0d2645d77910bad14c10651d4d56569c929b2ae))
* **theme:** add a header theme toggle & activate Bootstrap dark cascade ([559722f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/559722f6febc7fad0e78c25644c4e192c108d8e2))
* **theme:** brighter interactive primary for buttons ([edd41c5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/edd41c53e8ec883eda57cf76d3fbde4a12411b3e))
* **theme:** improve text readability on primary fillers ([1be080a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1be080a3108d22ddd6dc1f1b0adc82e308e9bbf6))
* **themes:** customize theme via gitignored _custom.scss ([#1539](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1539)) ([db2c579](https://github.com/Vatsim-Scandinavia/controlcenter/commit/db2c579a334b85ca785e41b5b1079c7adafbd727))
* **reports:** add sessions-per-rating chart to training statistics view ([#1525](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1525)) ([06a17a9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/06a17a9e7e0a89e3db81b959b83d86d6a6c1ebcb))
* **logs:** install spatie/laravel-activitylog and make migration ([301f67c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/301f67cbbcb02bacb6b3d7b0d4fb3250770a1d23))
* **logs:** support automatic audit logging on per-model basis ([cb64b54](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cb64b54714fb642bdc7cc2b4573b25699953587b))
* **roles:** add matrix permisison entries for role migration ([f18741b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f18741ba28f847f8c55522b8012df08035b43b68))
* **roles:** create audit logs for role assignments ([f5b5c63](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f5b5c63e5eb9535beaae5e4b0dd04edfc1f418fe))
* **front:** replace hardcoded tagline with APP_TAGLINE config ([#1496](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1496)) ([87ef518](https://github.com/Vatsim-Scandinavia/controlcenter/commit/87ef518e4021c993f21fcc146760bc961c036624))
* **roles:** add director role & make admins global ([#1497](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1497)) ([3df93c6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3df93c62f9ff4efbe9836a6199cbacb01dd61fa5))
* **roles:** add director role & restrict admin to global scope ([3df93c6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3df93c62f9ff4efbe9836a6199cbacb01dd61fa5))
* **feedback:** restrict correlated feedback to roles' area ([#1479](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1479)) ([de6ed14](https://github.com/Vatsim-Scandinavia/controlcenter/commit/de6ed1477c589ff5bfda2e02a5a4c5f61da43145))
* **roles:** introduce navigation editor support ([#1476](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1476)) ([4885833](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4885833e102c278e679311a5f24acaab980b1b56))
* add reusable area-picker for area-limited views ([022c6e8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/022c6e8b32b7ca7675b26eded9ac83bdbcd01e78))
* **perms:** granular permissions for training reports and activities ([a130061](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a130061c69b71c445faf968c7a9650c634a6c198))
* transition to granular configuration-based roles and permissions ([01e88d3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/01e88d3bfaf021b02f984abb4bd364e897f9a818))
* add qualification period activity and last online statistics to ATC roster ([#1393](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1393)) ([076b664](https://github.com/Vatsim-Scandinavia/controlcenter/commit/076b66469a6946ff03ee4c5de684e9b78e304178))
* **admin:** add ability to manage positions & frequencies ([#1407](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1407)) ([fdf3c9e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fdf3c9e413a534e73f97fa8e31402fe02fa77f52))
* **reports:** add experimental support for date range ([58f0c04](https://github.com/Vatsim-Scandinavia/controlcenter/commit/58f0c04a369da7d4f41224e445afcbe99395ee86))
* **reports:** separate pass and fail exams with ratings ([c4ce5ee](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c4ce5ee1c3c05b306d9c312352b00987db192734))
* **themes:** dynamic theme support ([#1369](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1369)) ([64ca4e6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/64ca4e671726733a9eba19b1671e2706c92f1d35))
* **themes:** experimental dark theme support ([#1369](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1369)) ([64ca4e6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/64ca4e671726733a9eba19b1671e2706c92f1d35))
* **themes:** vite theme variables no longer supported ([#1369](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1369)) ([64ca4e6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/64ca4e671726733a9eba19b1671e2706c92f1d35))
* **user-details:** display recent ATC sessions on user page ([#1451](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1451)) ([72a2433](https://github.com/Vatsim-Scandinavia/controlcenter/commit/72a2433e61c0ee69477a631e7c558f70971f2354))


### Bug Fixes

* **feedback:** avoid table jumping in ([#1622](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1622)) ([046036d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/046036d97a77b1898ceb9c7df3731025debcb518))
* **sidebar:** correctly mark feedback section as active ([35f02f1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/35f02f1c9f12e088ff3df71b962a611196c90829))
* **user:** make activity graph reflow on browser resize ([b5e2535](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b5e253550baa381228e74c9531f15dca1f479fe6))
* **user:** move activity & recent connections below endorsements ([24440a2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/24440a2d620c67fa80d7140b19bc9cdef1446d37))
* **users:** correctly move staff to the right side of training staff ([f37571f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f37571f36a0bb28f1fb913893bbf3786e1224df0))
* **feedback:** harden the feedback backend ([a0be344](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a0be344d291a54d3710a47fd88f2560321133345))
* **feedback:** normalise feedbackEnabled as setting key ([f0021a1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f0021a1b6e52bf7fc5ff805258b381dd6e1816b4))
* **user:** move staff option to the right of training staff ([37c8e98](https://github.com/Vatsim-Scandinavia/controlcenter/commit/37c8e98c57a6cd00c13798120e20676728e16eb7))
* **deps:** update dependency laravel-vite-plugin to v3 ([79d5396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79d5396bf4d27fad9432e401d41f2b640e448cee))
* **deps:** update dependency vite to v8 ([79d5396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79d5396bf4d27fad9432e401d41f2b640e448cee))
* **deps:** upgrade various dependencies ([#1573](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1573)) ([79d5396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79d5396bf4d27fad9432e401d41f2b640e448cee))
* **profile:** recent connections show date instead of callsign ([#1564](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1564)) ([b7a2030](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b7a20302a964a3adcd17038afacf33f5d77a5f10))
* **style:** editing a timeline comment no longer makes the text box undreadable ([9eea002](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9eea0021d100bfa7c8bdb8debb8df9a85ccdd4d9))
* **style:** use keyframes to flash timeline comment edit box ([9eea002](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9eea0021d100bfa7c8bdb8debb8df9a85ccdd4d9))
* **theme:** make alert box links legible again ([#1570](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1570)) ([2a11121](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2a11121bfa0c1e8faf710f1bcf39c9e193fc88c0))
* **psql:** training interest expiry should be stored as integer ([#1552](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1552)) ([fadae16](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fadae16dd8b6f90cfbf085ab929fe224f95d8bdf))
* **roster:** allow sorting of last online & hours last year ([24da025](https://github.com/Vatsim-Scandinavia/controlcenter/commit/24da025b412a29f0603f9e8418b5da0b563124fb))
* **training:** alert when moving away from report with changes ([25bb64c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/25bb64c690114b7806de983e68bd6751af9eff94))
* **vateud:** use enum-backed int for rating comparisons ([#1563](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1563)) ([c199e05](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c199e05dcc4aa125020879de84e4ccfe7b608242))
* **theme:** brighten outline-primary resting state ([a7753bd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7753bd5b3ca594d860c5ff09d35611f94cda940))
* **theme:** correct primary colours for dark theme ([4deb43b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4deb43bcc59598005ab61c20ba1295509bc128cf))
* **theme:** customise border colors via CSS variables ([2f2e48e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2f2e48e05edfc12b90834a68a08aff58519a2373))
* **theme:** raise dark muted-text contrast to AA ([fdb839c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fdb839c642fbaded3b1f90b46ede99854b37b5f8))
* **theme:** resolve dark gray-ramp collision with card surface ([c497806](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c49780639e350e61a105bde9cebcbad6f0207275))
* **theme:** theme outline buttons more visible ([338321d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/338321da5c3a36f317d0c8b6c8ca433ef55951f6))
* **theme:** theme-aware table row backgrounds ([be9c09b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/be9c09b9e4aae249cb1899ebf8c6bb93d67953c0))
* **theme:** tweak dark-mode primary color for legibility ([b117435](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b117435749fe7bb5f7b56d5d6c4417bc743c4b93))
* **training:** add missing clipboard icon next to 'areas to improve' ([3f835ef](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3f835ef2397a3b6274d978bc24baf124aee62d83))
* **dev:** update nix flake to PHP 8.4 and 8.5 only ([11ee077](https://github.com/Vatsim-Scandinavia/controlcenter/commit/11ee077585fa33c09c1dc83bb7aa95317b92ba12))
* **dev:** update sail Docker configuration to PHP 8.4 ([#1537](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1537)) ([4ff5194](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4ff51940bfea9c888bbf6dfa79e016885cff4a40))
* **docs:** clarify activity documentation and update last online in job ([413a8de](https://github.com/Vatsim-Scandinavia/controlcenter/commit/413a8de8e8b1928bec3760505802e77ffb4de6a2))
* **feedback:** change controller column filter control to input ([#1540](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1540)) ([26214fd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/26214fd4101311c9648d355baa69487ba746eeda))
* **theme:** wire --bs-border-color to --border-color theme variable ([98a0a53](https://github.com/Vatsim-Scandinavia/controlcenter/commit/98a0a5397dcbfb18bea422112e475875bc573130))
* update Docker configuration to PHP 8.4 ([4ff5194](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4ff51940bfea9c888bbf6dfa79e016885cff4a40))
* remove flux and tailwindcss to avoid overlap and invisible menu ([#1531](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1531)) ([ec8a8a3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ec8a8a3f1d78badb2190cfb84356b22c037429d7))
* **reports:** place training sessions per rating at the bottom ([#1528](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1528)) ([96c2178](https://github.com/Vatsim-Scandinavia/controlcenter/commit/96c21780e09bb3ba19ca6b86bc7f4d4837a7b669))
* **reports:** track and sort by activity date (e.g. publish time) ([#1524](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1524)) ([ab22dac](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ab22dac361cd8e5d050bfd58daac7681345d0145))
* **positions:** log changes to FIR positions ([#1510](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1510)) ([ce63fa1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ce63fa18fbe65111a73f98e4a776a7935cf25227))
* **notifications:** drive training notification BCC from permissions ([d4034d7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d4034d7476b494cc5a384718d33584ac0b0fe905))
* **bookings:** create shared booking service with sweatbook ([#1498](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1498)) ([5afaa3b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5afaa3bcf70c7c12980babcdda52d14ab97becfe))
* **booking:** facility training no longer bypasses position rating check ([#1492](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1492)) ([c5c0186](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c5c0186220b3c3ae762ee01c1f4c7d285fa779c1))
* **booking:** use highest vatsim rating for combined training checks ([#1489](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1489)) ([f216983](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f216983d08e691317647aa985ac150ad5f35f20a))
* **deps:** upgrade laravel/framework to v13 and PHP &gt;=8.3 ([ff35c4c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ff35c4cae0b6f97f00c27a38051244a85d99fd68))
* **deps:** upgrade tinker, phpunit, and several other packages ([11424e6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/11424e6f871a7b671345e874492133f61de1184a))
* **docs:** refresh and pin docs to mkdocs &lt;2.0.0 ([1d86604](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1d8660408b91758b488c40718213fad216510f8b))
* **perms:** enforce area scope on role assignments ([ab15728](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ab15728393fe7d8e3fbe980a69e11fe3c297a0f5))
* **training:** add rating ID existence validation to prevent ratingless trainings ([#1484](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1484)) ([c0e03c3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c0e03c323b27e8e604e9f10a788ae33f92fa3bd2))
* **training:** return type declarations for fetchVatsimHours and apply() ([#1484](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1484)) ([c0e03c3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c0e03c323b27e8e604e9f10a788ae33f92fa3bd2))
* **perms:** allow global admins to grant/revoke admin role via policy ([0c12ff6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0c12ff6ee51822dd1d762b34a42460f4f808e22c))
* **perms:** push all roles to the activity log controller ([649ca31](https://github.com/Vatsim-Scandinavia/controlcenter/commit/649ca31fcdc45e01c6f03be2954fd0bc68b2aaa3))
* **perms:** rename $groups to $roles in user controller and view ([a58476e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a58476e2b58fb4d67b9ca9301310664071819834))
* **perms:** split VISITING and EXAMINER endorsements into dedicated permissions ([a4775bd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a4775bdc7dc9aec857a0de1a5c757189be4f690b))
* **perms:** support permissions and areas with Blade directive [@can](https://github.com/can)  ([ca5b5a3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ca5b5a3f6233cedc677b8d76fb4013bc6e74cc18))
* allow visitors with active trainings to set booking tags ([#1454](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1454)) ([14ba3ed](https://github.com/Vatsim-Scandinavia/controlcenter/commit/14ba3ed57d6a5cf33dc45a8c2991df977cc1aae6))
* clean positions views ([fdf3c9e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fdf3c9e413a534e73f97fa8e31402fe02fa77f52))
* **deps:** upgrade to latest mkdocs-material et al ([#1433](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1433)) ([27f1603](https://github.com/Vatsim-Scandinavia/controlcenter/commit/27f1603cffe7aa69a0c93cfa995a7e9b67d2573f))
* **docs:** extraneous asterisk in 7ca5935c ([6b59055](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6b59055344cd26de3319c4ba4d73f41162336110))
* limit positions to those you have access to ([fdf3c9e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fdf3c9e413a534e73f97fa8e31402fe02fa77f52))
* **profiles:** use new StatSim endpoint for ATC Activity statistics ([#1404](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1404)) ([098227d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/098227db0499df9286c14904fd1e6fed17d572ca))
* remove outdated reference of VITE_THEME ([3c6b591](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3c6b591dd2a1be1fb784c82ed468c47a541f98f3))
* **reports:** include GCAP endorsements in pass/fail statistics ([c80cf31](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c80cf31de7cccd0989f9b5723186bd879341587d))
* restrict valid frequencies to the real ones ([#1415](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1415)) ([48eba03](https://github.com/Vatsim-Scandinavia/controlcenter/commit/48eba03f109afd2afd9836cd4f968d9ea5e7b7be))
* show drop-down for areas to select ([fdf3c9e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fdf3c9e413a534e73f97fa8e31402fe02fa77f52))
* show rating name on overview page ([fdf3c9e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fdf3c9e413a534e73f97fa8e31402fe02fa77f52))
* **stats:** improve input validation, normalization & controller ([be6189c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/be6189cfb15b9b4f1aa81ee202f963f8374765b6))
* **statsim:** use statsim_ prefix rather than stats_ ([4e794d3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4e794d35a79f5e81ffe708688963c365a8dfb9b4))
* **stats:** only specify statsim url in config ([f9b3937](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f9b39370abf6401bbc61c2e8a7e4231ea6111e74))
* **stats:** simplify urls under user and /statistics ([1f3390f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1f3390fc22e1ec00569533e6d4602cf165c20130))
* **style:** make topbar visible in light theme & use currentColor ([94494b4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/94494b4583cd9fc08215c9162cc9d06ef2cc6315))
* **theme:** override list group colors for the dark theme [skip ci] ([95f209a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/95f209a8333b8349e9fd98c169988c081c75aef9))
* **theme:** use SVG instead of source in topbar ([5d3c389](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5d3c389d51be299c03c2264f738dde174ba7883b))
* **training:** removes mentors when training is closed automatically ([#1384](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1384)) ([c0ea3f2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c0ea3f2a61d22576e3a395474b5aec0a2192b8f7))
* use bootstrap table for sort and filter ([fdf3c9e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fdf3c9e413a534e73f97fa8e31402fe02fa77f52))
* use same add/create button as other pages ([fdf3c9e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fdf3c9e413a534e73f97fa8e31402fe02fa77f52))


### Performance Improvements

* **training:** collapse queries for examination and training reports ([4e69315](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4e69315cd8837b5c960b8c033403a9bb4d129ae1))
* **user profile:** vastly reduce number of queries ([#1482](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1482)) ([9e20920](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9e20920e45116f3e387d11baa1c9561bbb29466e))
* **user:** eliminate duplicate queries for active trainings ([6133b89](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6133b89ddd7bf03d96ff3c2ada322b2eec3ec0f0))


### Code Refactoring

* require PHP 8.4+ due to activity logs ([49983f4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/49983f4ff2477ba9f983264cb3ffde59137b5223))
* remove unused laravel/ui ([4bda52e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4bda52e6718aa3c96fa08b1beec003ea153f4916))


### Miscellaneous Chores

* **deps:** update a bunch of different dependencies ([#1610](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1610)) ([a7f37a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7f37a45cb3079217fb26a4acce1191dfb64ffa2))
* **deps:** update actions/setup-node action to v7 ([a7f37a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7f37a45cb3079217fb26a4acce1191dfb64ffa2))
* **deps:** update dependency guzzlehttp/guzzle to v8 ([a7f37a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7f37a45cb3079217fb26a4acce1191dfb64ffa2))
* **deps:** update dependency laravel-vite-plugin to v3.2.0 ([792c1ca](https://github.com/Vatsim-Scandinavia/controlcenter/commit/792c1ca4553120b070cab1a1936f4e0638b2872e))
* **deps:** update dependency laravel/framework to v13.25.0 ([#1617](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1617)) ([efa1c61](https://github.com/Vatsim-Scandinavia/controlcenter/commit/efa1c617070c32f90932d4af8e23956e0b3758ed))
* **deps:** update dependency laravel/pint to v1.30.5 ([a7f37a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7f37a45cb3079217fb26a4acce1191dfb64ffa2))
* **deps:** update dependency league/commonmark to v2.10.0 ([a7f37a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7f37a45cb3079217fb26a4acce1191dfb64ffa2))
* **deps:** update dependency livewire/flux to v2.16.0 ([a7f37a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7f37a45cb3079217fb26a4acce1191dfb64ffa2))
* **deps:** update dependency livewire/livewire to v4.4.0 ([a7f37a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7f37a45cb3079217fb26a4acce1191dfb64ffa2))
* **deps:** update dependency mockery/mockery to v1.6.13 ([792c1ca](https://github.com/Vatsim-Scandinavia/controlcenter/commit/792c1ca4553120b070cab1a1936f4e0638b2872e))
* **deps:** update dependency pdm to v2.28.1 ([a7f37a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7f37a45cb3079217fb26a4acce1191dfb64ffa2))
* **deps:** update dependency phpunit/phpunit to v13.3.1 ([792c1ca](https://github.com/Vatsim-Scandinavia/controlcenter/commit/792c1ca4553120b070cab1a1936f4e0638b2872e))
* **deps:** update dependency sass to v1.102.0 ([a7f37a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7f37a45cb3079217fb26a4acce1191dfb64ffa2))
* **deps:** update dependency spatie/laravel-activitylog to v5.1.0 ([#1619](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1619)) ([f5d9c1c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f5d9c1c23de9ca6e9ff62f89838903b5b1691bca))
* **deps:** update dependency spatie/laravel-login-link to v1.6.7 ([792c1ca](https://github.com/Vatsim-Scandinavia/controlcenter/commit/792c1ca4553120b070cab1a1936f4e0638b2872e))
* **deps:** update even more dependencies ([#1616](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1616)) ([792c1ca](https://github.com/Vatsim-Scandinavia/controlcenter/commit/792c1ca4553120b070cab1a1936f4e0638b2872e))
* **deps:** update github artifact actions ([a7f37a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7f37a45cb3079217fb26a4acce1191dfb64ffa2))
* **deps:** update actions/cache action to v6 ([79d5396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79d5396bf4d27fad9432e401d41f2b640e448cee))
* **deps:** update additional minor dependencies ([fb0c921](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fb0c921bf0d5f0f07b7276e741af4684a23b6157))
* **deps:** update dependency @vitejs/plugin-vue to v6.0.8 ([79d5396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79d5396bf4d27fad9432e401d41f2b640e448cee))
* **deps:** update dependency guzzlehttp/guzzle to v7.15.1 [security] ([79d5396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79d5396bf4d27fad9432e401d41f2b640e448cee))
* **deps:** update dependency laravel/framework to v13.23.0 ([79d5396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79d5396bf4d27fad9432e401d41f2b640e448cee))
* **deps:** update dependency laravel/sail to v1.64.0 ([79d5396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79d5396bf4d27fad9432e401d41f2b640e448cee))
* **deps:** update dependency pdm to v2.28.0 ([79d5396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79d5396bf4d27fad9432e401d41f2b640e448cee))
* **deps:** update dependency phpunit/phpunit to v13 ([79d5396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79d5396bf4d27fad9432e401d41f2b640e448cee))
* **deps:** update docker.io/library/php docker tag to v8.5.9 ([fb0c921](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fb0c921bf0d5f0f07b7276e741af4684a23b6157))
* **deps:** update mysql docker tag to v8.4.11 ([fb0c921](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fb0c921bf0d5f0f07b7276e741af4684a23b6157))
* **deps:** update node.js to v24.18.1 ([79d5396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79d5396bf4d27fad9432e401d41f2b640e448cee))
* **deps:** update node.js to v24.19.0 ([fb0c921](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fb0c921bf0d5f0f07b7276e741af4684a23b6157))
* change controller column filter control to input  ([26214fd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/26214fd4101311c9648d355baa69487ba746eeda))
* **deps:** update actions/checkout action to v7 ([#1542](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1542)) ([5267315](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5267315472ae3001913f4f4bbd75543c4cdb079d))
* **deps:** update dependency guzzlehttp/guzzle to v7.12.1 ([#1529](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1529)) ([095ee16](https://github.com/Vatsim-Scandinavia/controlcenter/commit/095ee168f1965bab0fc32609d152676bd57e25f6))
* **deps:** update dependency laravel/framework to v13.16.1 ([#1534](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1534)) ([67459b7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/67459b7fbef2ed6f2f2b483ee440c5dde1809d3e))
* **deps:** update dependency laravel/pint to v1.29.3 ([#1530](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1530)) ([234c215](https://github.com/Vatsim-Scandinavia/controlcenter/commit/234c215e16cde36579a0488370225ce8c70285e8))
* **deps:** update dependency livewire/flux to v2.15.0 ([#1541](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1541)) ([fc1ae68](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fc1ae683c04b3ee4eda6f450e939dc6a20418ca3))
* **deps:** update mlocati/php-extension-installer docker tag to v2.11.12 ([#1533](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1533)) ([aeee457](https://github.com/Vatsim-Scandinavia/controlcenter/commit/aeee457bf15fa01cdfcb09e9f50873242f354a22))
* **deps:** update mysql docker tag to v8.4.10 ([#1535](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1535)) ([ac348fc](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ac348fc9f8d27e79053e5ff118bcc7eb17cd312d))
* **deps:** update node.js to v24.17.0 ([#1536](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1536)) ([aa70b46](https://github.com/Vatsim-Scandinavia/controlcenter/commit/aa70b463dd3cec3f266dbca31fa16101f13f49b9))
* **deps:** update ubuntu docker tag to v26 ([#1520](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1520)) ([6883471](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6883471c9204a419108f642d117768d21c12b143))
* **deps:** update dependency @vitejs/plugin-vue to v6.0.7 ([#1458](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1458)) ([e359038](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e35903850a58ec30116ff4b34f7e90209a5d1a17))
* **deps:** update dependency core-js to v3.49.0 ([#1494](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1494)) ([e7a2b02](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e7a2b0242b3e2b4c36e45b15175fa2fb8adf758a))
* **deps:** update dependency easymde to v2.21.0 ([#1502](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1502)) ([1fda430](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1fda430f8f7b7523a7c26bc555628164de763c25))
* **deps:** update dependency pdm to v2.27.0 ([#1512](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1512)) ([ff4ccb7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ff4ccb7604313b87ecde8e625d96f078f654028b))
* **deps:** update dependency phpunit/phpunit to v12.5.30 ([#1516](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1516)) ([8ba21bf](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8ba21bf2f01b5180651c5282ec2946cadd607e47))
* **deps:** update dependency sass to v1.101.0 ([#1258](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1258)) ([4301da4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4301da4945b93d132c99a3a07aae2e555057ac87))
* **deps:** update dependency vite to v7.3.5 ([#1487](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1487)) ([a947db0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a947db0b2a3e9dac84e31fd30831491a26a8e5f1))
* **deps:** update docker/build-push-action action to v7 ([#1515](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1515)) ([a89af42](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a89af4252a4a1f38ed8ea18e1335724ce2d5fb9e))
* **deps:** update docker/login-action action to v4 ([#1517](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1517)) ([97f6190](https://github.com/Vatsim-Scandinavia/controlcenter/commit/97f619064602dc9301ebfd84bca0797337837058))
* **deps:** update docker/metadata-action action to v6 ([#1518](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1518)) ([2073ed1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2073ed1a60f75789c7bfd928692fa16d57a1a321))
* **deps:** update docker/setup-buildx-action action to v4 ([#1519](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1519)) ([54e0e91](https://github.com/Vatsim-Scandinavia/controlcenter/commit/54e0e91a6ee87d6c33866d647fd30016ebac5618))
* **deps:** update mlocati/php-extension-installer docker tag to v2.11.9 ([#1513](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1513)) ([ba6a353](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ba6a3531cdf7cb9b48c354248735056713973e79))
* **deps:** update mysql docker tag to v8.4.9 ([#1490](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1490)) ([a9b87b1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a9b87b16a93171d3d90116d21cd979d21ea1f585))
* **deps:** update node.js to v24.16.0 ([#1439](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1439)) ([ad13f2b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ad13f2ba9a1bce87c0262951f898c5fa2a93a970))
* **deps:** update tailwindcss monorepo to v4.3.1 ([#1506](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1506)) ([57f0e52](https://github.com/Vatsim-Scandinavia/controlcenter/commit/57f0e52cb9850981976d20cc40c254b0756bb2da))
* **deps:** update vue monorepo to v3.5.38 ([#1491](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1491)) ([cb5df21](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cb5df210c462055158c52271f3fc7c04448c07bf))
* **deps:** update dependency bootstrap-table to v1.27.3 ([#1465](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1465)) ([64209f4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/64209f409d73457d0ed8f2c160e194ef6d14c060))
* **deps:** update docker.io/library/php docker tag to v8.5.7 ([#1488](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1488)) ([518d79a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/518d79ae49a09566812f234165fe4e1027cc5513))
* add Tailwind v4 + SortableJS ([7cf4644](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7cf4644bdc0ff116c4783668dca0cc370271d686))
* **docs:** remove goofy pipe docs ([286be9a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/286be9a2a255a83e5f9cde3326be133fe0ea7887))
* install Livewire 3 and Flux v4 ([6fbf1f6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6fbf1f6d0731720fb90c6fdc77aff3e40d03015b))
* rebuild npm lock ([df9846d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/df9846d00fc7593a3acfc0d0910d94dded24f715))
* **ci:** Resolve build error with new expi themes ([be55639](https://github.com/Vatsim-Scandinavia/controlcenter/commit/be556395dd465ebf2a2841ebfa3d4630401ea7cd))
* **deps:** downgrade symfony/clock to v7.4 ([e63f244](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e63f244b83daf0f9b4012cbd348eb24a379a3b30))
* **deps:** update dependency @fortawesome/fontawesome-free to v7.2.0 ([#1413](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1413)) ([4297d6a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4297d6aa38fd2125e473c36b90f9e7533ead19d2))
* **deps:** update dependency @vitejs/plugin-vue to v6.0.4 ([#1399](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1399)) ([3c1a97b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3c1a97b29133b264c255b3e46641681c3de8a1ca))
* **deps:** update dependency barryvdh/laravel-debugbar to v3.16.5 ([#1389](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1389)) ([b1b45ca](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b1b45cab2ca2ca06fd84116ae34191f3f7a14284))
* **deps:** update dependency bootstrap-table to v1.27.0 ([#1423](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1423)) ([61f9655](https://github.com/Vatsim-Scandinavia/controlcenter/commit/61f96554493830e48a35a964dc5fcc03ff8a2a48))
* **deps:** update dependency bootstrap-table to v1.27.1 ([#1460](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1460)) ([1a10536](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1a10536b5a796e39baccfd068ceceeca34514b35))
* **deps:** update dependency core-js to v3.48.0 ([#1391](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1391)) ([be18397](https://github.com/Vatsim-Scandinavia/controlcenter/commit/be183974987da65555359a88b8f6587bb9826ce4))
* **deps:** update dependency fruitcake/laravel-debugbar to v4.0.9 ([#1425](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1425)) ([f617183](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f61718373f38059349f9aba83e90f66192deeba8))
* **deps:** update dependency fruitcake/laravel-debugbar to v4.2.4 ([#1446](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1446)) ([ffd58e6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ffd58e6fcdb1c00d423f8ef9d9c8af69ad620cd7))
* **deps:** update dependency larastan/larastan to v3.9.2 ([#1349](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1349)) ([a03d05f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a03d05f396735a5e0184a9c846f8deba1fdf7664))
* **deps:** update dependency laravel-vite-plugin to v2.1.0 ([#1382](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1382)) ([8617091](https://github.com/Vatsim-Scandinavia/controlcenter/commit/861709129bf1962c741646657ad391425903fddd))
* **deps:** update dependency laravel/framework to v12.51.0 ([#1335](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1335)) ([5fc9908](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5fc9908a6ee61f2db85faa9350bd9249aa1d2f83))
* **deps:** update dependency laravel/framework to v12.52.0 ([#1426](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1426)) ([f4d7c46](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f4d7c4600f6b0d41ea4ccd64f887c598e70217db))
* **deps:** update dependency laravel/pint to v1.27.1 ([#1411](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1411)) ([fab4052](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fab4052a8ea4d2c5c07c71103390eaa82b81c703))
* **deps:** update dependency laravel/sail to v1.53.0 ([#1414](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1414)) ([f9060ff](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f9060ff748172cd58df6104c489999e3db513d45))
* **deps:** update dependency laravel/tinker to v2.11.1 ([#1412](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1412)) ([d0ca5d7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d0ca5d77d3e771a3b20fe7ca0c50159096d53abc))
* **deps:** update dependency league/commonmark to v2.8.2 [security] ([#1452](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1452)) ([f00ba9e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f00ba9e30c26ffb071d35a85b75bc8c4a2e694c0))
* **deps:** update dependency nunomaduro/collision to v8.9.1 ([#1424](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1424)) ([51111b4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/51111b4ad377ed814bd2a385b1716e25f5f8e71c))
* **deps:** update dependency phpunit/phpunit to v11.5.50 [security] ([#1395](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1395)) ([a49d5e6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a49d5e64cadd4517650e635c46b163b0f941294a))
* **deps:** update dependency phpunit/phpunit to v11.5.52 ([#1403](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1403)) ([95def4f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/95def4f513c85fb3db5c568c0e60bdc9f453f6f0))
* **deps:** update dependency phpunit/phpunit to v11.5.53 ([#1410](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1410)) ([1f18258](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1f182586476c2a0d708bd6b4c36e44d869490423))
* **deps:** update dependency phpunit/phpunit to v11.5.55 ([#1428](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1428)) ([d771f0c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d771f0cb837ea3c3f83f5a71c3bc832072e1b7ef))
* **deps:** update dependency sentry/sentry-laravel to v4.25.0 ([#1447](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1447)) ([c3ff2ef](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c3ff2efccf8d6b44376441ae7948a12e88dfebb5))
* **deps:** update dependency spatie/laravel-ignition to v2.10.0 ([#1380](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1380)) ([15ee911](https://github.com/Vatsim-Scandinavia/controlcenter/commit/15ee911f69f1e0a05a92194b2deb1a346a31c185))
* **deps:** update dependency spatie/laravel-ignition to v2.12.0 ([#1442](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1442)) ([a263585](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a2635855b3d7b4ef2a5f60610db020e3d4476f92))
* **deps:** update dependency vite to v7.3.2 [security] ([#1456](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1456)) ([e8fbea3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e8fbea3d3f405c58a24a75f2bc1c2f821f70a108))
* **deps:** update dependency vue to v3.5.27 ([#1379](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1379)) ([1c2a6a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1c2a6a4a6879ecd02a63060f2e3a5bda5cbac494))
* **deps:** update dependency vue to v3.5.28 ([#1406](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1406)) ([3cd2b8f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3cd2b8f9efec558fed46544592fbadacbaa1adde))
* **deps:** update dependency vue to v3.5.32 ([#1435](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1435)) ([9256001](https://github.com/Vatsim-Scandinavia/controlcenter/commit/92560012a611c84177156392c93890d42a364f6a))
* **deps:** update docker.io/library/php docker tag to v8.5.3 ([#1375](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1375)) ([be17058](https://github.com/Vatsim-Scandinavia/controlcenter/commit/be17058091c5aac043ab79cb5ce813a3a1faa400))
* **deps:** update mlocati/php-extension-installer docker tag to v2.9.30 ([#1357](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1357)) ([39b01dc](https://github.com/Vatsim-Scandinavia/controlcenter/commit/39b01dcdd1ec151489f5ae930147ade9e9a2dfcd))
* **deps:** update mysql docker tag to v8.4.8 ([#1390](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1390)) ([4708b74](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4708b74be2d285ab72ae19dfd0eae36ecb577c79))
* **deps:** update node.js to v24.13.0 ([#1355](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1355)) ([f95e28c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f95e28c26f60281bfe6db7c6ddfc3bb7edcca155))
* **deps:** update node.js to v24.13.1 ([#1416](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1416)) ([cf1cb1c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cf1cb1c03e5c6ad09c45949547ee55ed6a7f082e))
* **deps:** upgrade laravel-debugbar to v4 ([1963d4f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1963d4f799cc0ad2050836837a9db2d6ee500e4e))
* Update Read-me ([#1397](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1397)) ([d20cf5c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d20cf5c3f78766c858c8685959cdfa2cc13ee947))

## [6.4.3](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.4.2...v6.4.3) (2026-01-19)


### Features

* New development environment/container. ([#1345](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1345)) ([68341e5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/68341e5edf2f1f6e63b06f7ae69a824b8c82a2dc))


### Bug Fixes

* **ci:** run matrix of tests ([c8127d9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c8127d915bdff4dc6e163ba315f7cf4cd4463c92))
* **deps:** support PHP 8.5 ([9264758](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9264758ffaa8054ddd218f51469f7bd2298a7cbe))
* improve sorting and filtering behavior for mentor's "Last Report" column ([f2535f4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f2535f4720dd419125d27c41ca3dbecad3610aff))
* **reports:** passed and failed exams overview ([#1347](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1347)) ([09b26ae](https://github.com/Vatsim-Scandinavia/controlcenter/commit/09b26aece33ec4d5c55f86473952f8a38a960fb7))


### Miscellaneous Chores

* **deps:** update actions/cache action to v5 ([#1376](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1376)) ([b3fa40d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b3fa40ddddc8dc99407ef98299e377490590148a))
* **deps:** update actions/checkout action to v6 ([#1377](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1377)) ([a98bd4b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a98bd4b306817a5e7987716d08d38f1cad791774))
* **deps:** update dependency @vitejs/plugin-vue to v6.0.3 ([#1370](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1370)) ([8f60bee](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8f60bee5a3c792158357ab6c49cd715ad4b6e47b))
* **deps:** update dependency bootstrap-table to v1.26.0 ([#1374](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1374)) ([4be7968](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4be7968615041495e21aa5ac10e2fe95c5c0a69c))
* **deps:** update dependency core-js to v3.47.0 ([#1358](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1358)) ([f74c909](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f74c909c7b82b84709fa67b15bc24e4c4ee0a57a))
* **deps:** update dependency vite to v7.3.1 ([#1352](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1352)) ([e4837e2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e4837e21d1b9a14524330f674d8855c19f899160))
* **deps:** update dependency vue to v3.5.26 ([#1353](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1353)) ([258478e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/258478e15ff06216060acb16ea967903c4db994e))
* **deps:** update mysql docker tag to v8.4.7 ([#1371](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1371)) ([c000510](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c0005108ed3af768fe688615e4e0853fcc0ae845))

## [6.4.2](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.4.1...v6.4.2) (2025-11-01)


### Bug Fixes

* **booking:** prevent same-time bookings from being created and add a test ([#1346](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1346)) ([65791ca](https://github.com/Vatsim-Scandinavia/controlcenter/commit/65791cab905a71d2edaee998c26c2bdc45abae45))
* Dynamically render training report series ([#1338](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1338)) ([06ea90c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/06ea90c02b1a0cb9b5948e3fac9e29b49b917caf))
* **reports:** add best-effort support for SQLite ([099fe9a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/099fe9af2551064fba4afda0da7ebe2269e9709e))


### Performance Improvements

* eager-load ratings within areas ([0ff9480](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0ff94807b498756896fec0ad2eed8f87dd468e5d))
* eliminate one queue stats query ([7e64589](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7e64589e4140d986f460109f9f1751209402a301))
* get all card stats in one go ([097e14e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/097e14e4d373605fae9105a12716e56e0b61102c))
* reduce training requests queries with cursor ([6b86bf7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6b86bf709214e23f7d25e4f9a89c9cb9acc40c45))
* **reports:** do not loop through users to get accesses ([a167572](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a167572e5e85bc2aa977ca399307a5023dfa53a3))
* use database-sort rather than server-side ([41252d6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/41252d68fe88563ad935eb5e61e70b69b571070b))


### Miscellaneous Chores

* **deps:** replace google-github-actions/release-please-action action with googleapis/release-please-action v4 ([#1333](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1333)) ([4cba3d8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4cba3d8eb5083ab2e55509a8606cc77c15a23d55))
* **deps:** update dependency bootstrap-table to v1.25.0 ([#1336](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1336)) ([f0e99e1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f0e99e16610837ac399be1fb9dd92e07c20bfa14))
* **deps:** update dependency sentry/sentry-laravel to v4.18.0 ([#1331](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1331)) ([6c566d8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6c566d82806d6ce94c997065e590c6abc7d67a05))
* **deps:** update dependency vite to v7.1.11 [security] ([#1332](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1332)) ([6450be8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6450be8b59772dfc7199f3b22f2037b7a7978335))
* **deps:** update dependency vite to v7.1.12 ([#1340](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1340)) ([7c33f4a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7c33f4a3716eb64748bd3e2134dac2e02fd609bc))
* **deps:** update docker.io/library/php docker tag to v8.4.14 ([#1337](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1337)) ([f954bfc](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f954bfc816dd686c9ede92c80e742be3cd75f50c))
* **deps:** update node.js to v24.11.0 ([#1312](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1312)) ([66be2c6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/66be2c6501a88330d5183d1698c58a404cc85280))

## [6.4.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.4.0...v6.4.1) (2025-10-19)


### Bug Fixes

* Area moderators not able to assign buddies. ([#1327](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1327)) ([d312872](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d3128723e24b2dde9cc1f9d0cacf77463558dd7a))

## [6.4.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.3.7...v6.4.0) (2025-10-16)


### Features

* add support for buddies ([#1316](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1316)) ([36e00ba](https://github.com/Vatsim-Scandinavia/controlcenter/commit/36e00bae7a956d90e8a760c66906360002faf626))


### Miscellaneous Chores

* **deps:** update actions/setup-node action to v6 ([#1321](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1321)) ([75007e3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/75007e36727f5c15d3c37c4e9da6f91663a650d8))
* **deps:** update dependency chart.js to v4.5.1 ([#1320](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1320)) ([224e17f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/224e17fbd46278f582a860cb72b9eec8fed66acf))
* **deps:** update dependency core-js to v3.46.0 ([#1313](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1313)) ([80cd01e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/80cd01e840fea74fe39569adae16251cdbbded22))
* **deps:** update dependency laravel/framework to v12.33.0 ([#1308](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1308)) ([0e584ef](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0e584ef2d064a2b7fbea8ccca62ed4c6515a1a51))
* **deps:** update dependency laravel/framework to v12.34.0 ([#1324](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1324)) ([62577f5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/62577f53ac267116657e02301aba5865bf16f8ab))
* **deps:** update dependency sentry/sentry-laravel to v4.17.0 ([#1325](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1325)) ([f6b23b6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f6b23b685992ac91300e6479738e3e109b77563c))
* **deps:** update dependency vite to v7.1.10 ([#1323](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1323)) ([fd80c45](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fd80c45ca7daee2a42b7e7c56b11bb38c182cf82))
* **deps:** update mlocati/php-extension-installer docker tag to v2.9.13 ([#1311](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1311)) ([9344303](https://github.com/Vatsim-Scandinavia/controlcenter/commit/93443032469b7013ed3e0ac44d0ba7c82922dd40))

## [6.3.7](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.3.6...v6.3.7) (2025-10-09)


### Bug Fixes

* do not allow access to draft reports when trainee is also a mentor ([#1309](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1309)) ([ed13d47](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ed13d47108f88e0993720d8f4ae059316f9fe122))


### Miscellaneous Chores

* **deps:** update actions/setup-node action to v5 ([#1271](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1271)) ([3e82616](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3e826162b307815fe5941841bea6d7f94739c1e1))
* **deps:** update dependency @fortawesome/fontawesome-free to v7.1.0 ([#1307](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1307)) ([417c0e2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/417c0e2d003191c3bab27720d86b7240bd42e6eb))
* **deps:** update dependency laravel/framework to v12.32.5 ([#1284](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1284)) ([9b50f33](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9b50f33bb575d1b9dba92f1f1e4a33607a685010))
* **deps:** update dependency laravel/pint to v1.25.1 ([#1285](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1285)) ([99c0e91](https://github.com/Vatsim-Scandinavia/controlcenter/commit/99c0e9165aa8ab0e63b23445a57f622ff3750e1f))
* **deps:** update dependency phpunit/phpunit to v11.5.42 ([#1299](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1299)) ([4af76da](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4af76da7d22ec80923e1d53459ef331332c96423))
* **deps:** update dependency vite to v7.1.9 ([#1306](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1306)) ([0f78daa](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0f78daa28f74cb2234af75421989255f74f2ba02))
* **deps:** update dependency vue to v3.5.22 ([#1293](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1293)) ([b2719ee](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b2719ee43cfc098566140b1fff22bce6d0e431df))
* **deps:** update docker.io/library/php docker tag to v8.4.13 ([#1294](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1294)) ([9c794fb](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9c794fbbbfbf14217a0266923972b8b51bc95420))
* **deps:** update mlocati/php-extension-installer docker tag to v2.9.11 ([#1300](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1300)) ([be30cd5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/be30cd5253e44763809a33f372114c5c98e74764))
* **deps:** update node.js to v24.9.0 ([#1281](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1281)) ([bb0553a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bb0553aa9df0ce0dcf94ec74da3653b261a97eb1))

## [6.3.6](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.3.5...v6.3.6) (2025-09-29)


### Bug Fixes

* split personal notifications from work notifications ([#1303](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1303)) ([03ebb96](https://github.com/Vatsim-Scandinavia/controlcenter/commit/03ebb9695076e46f4a9bf7cd3ab4ced82a84babe))

## [6.3.5](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.3.3...v6.3.5) (2025-09-29)


### Bug Fixes

* **dev:** add local ide-helper ([a8010df](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a8010dfa8bfe329fa85dd58feb6bc2881878adac))
* **feedback:** changed wording to request English only ([e83b698](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e83b69831946803bd98bac2c5ec97cb683fe366d))
* **training:** persist one-time links and improve redirection ([#1302](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1302)) ([008b921](https://github.com/Vatsim-Scandinavia/controlcenter/commit/008b921f8044ce91fe1c8615d1b2e390af252691))


### Miscellaneous Chores

* **deps:** update dependency phpunit/phpunit to v11.5.41 ([#1282](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1282)) ([c4a42d8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c4a42d8a272aefb2522eedb36dad6469e7df1b6c))
* **deps:** update dependency sentry/sentry-laravel to v4.16.0 ([#1280](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1280)) ([e4e063b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e4e063b9f62191c3f20fef11c5046501346b4ad5))
* **deps:** update dependency vite to v7.1.5 [security] ([#1276](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1276)) ([f517519](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f51751925468de6cf535fba0c59020a9114f985e))
* **deps:** update dependency vite to v7.1.7 ([#1292](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1292)) ([7a274d1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7a274d1dd24189cfa985de82b7d1407c3a020d1e))
* **deps:** update mlocati/php-extension-installer docker tag to v2.9.8 ([#1286](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1286)) ([28540b9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/28540b9b9d74e11ddaee9189c2725d97aa9a7cdd))

## [6.3.3](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.3.2...v6.3.3) (2025-09-05)


### Bug Fixes

* [#1265](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1265) ([ed391f2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ed391f2f0d2973351c4540db91e8fd2a93ee9384))


### Miscellaneous Chores

* **deps:** update dependency @fortawesome/fontawesome-free to v7.0.1 ([#1267](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1267)) ([11bc4ad](https://github.com/Vatsim-Scandinavia/controlcenter/commit/11bc4ad0508c84b2fcdfb5ae6e1c6e5c6a700d21))
* **deps:** update dependency bootstrap to v5.3.8 ([#1259](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1259)) ([5cf9bea](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5cf9bea3628cb07d9cde075c15cd330ff697c1b0))
* **deps:** update dependency laravel-vite-plugin to v2.0.1 ([#1260](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1260)) ([7a8b858](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7a8b8583684cd8968c922aed9d5702088cd6049a))
* **deps:** update dependency laravel/framework to v12.26.4 ([#1261](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1261)) ([6ad07a0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6ad07a0c70eb617a54bc992f129d0ec628c313b9))
* **deps:** update dependency laravel/framework to v12.28.1 ([#1272](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1272)) ([41b70b2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/41b70b28b7dd49e4b65e8af124de63811127ce3c))
* **deps:** update dependency phpunit/phpunit to v11.5.35 ([#1262](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1262)) ([4f04262](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4f042620e217516376812f0097e970661f0586fb))
* **deps:** update dependency phpunit/phpunit to v11.5.36 ([#1268](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1268)) ([6be8049](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6be8049f2b460f585c9ec90043780471f3faf6ef))
* **deps:** update dependency sentry/sentry-laravel to v4.15.3 ([#1269](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1269)) ([7243504](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7243504e6beff213e0dcdf45cf90aa36c4fce384))
* **deps:** update dependency vite to v7.1.4 ([#1270](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1270)) ([06e58bb](https://github.com/Vatsim-Scandinavia/controlcenter/commit/06e58bb2c28ffe55684e189faa22343c8ac0a222))
* **deps:** update dependency vue to v3.5.21 ([#1256](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1256)) ([df1f0c9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/df1f0c9aef4698a5763850f229e86999cea7768c))
* **deps:** update docker.io/library/php docker tag to v8.4.12 ([#1263](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1263)) ([cb9d271](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cb9d27124efe2a57f7c69320d96827c5244eca67))
* **deps:** update mlocati/php-extension-installer docker tag to v2.9.7 ([#1257](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1257)) ([638ce4b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/638ce4baf894499d0c6fb425d9a8082460ab97e8))
* **deps:** update node.js to v24.7.0 ([#1264](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1264)) ([3add085](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3add0854b90d94acb7a3870a1cf3bed198711da3))

## [6.3.2](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.3.1...v6.3.2) (2025-08-24)


### Bug Fixes

* drafts appearing in area filtered training activities ([6065143](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6065143ecdd9a72fcc42fcd3e044f006be067050)), closes [#1113](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1113)
* drafts disappearing when OTL still in session ([21f5ef5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/21f5ef50bd609334bed998a8505b344b8074a251))


### Miscellaneous Chores

* **deps:** update dependency core-js to v3.45.1 ([#1251](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1251)) ([c36797f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c36797ff03f87ccb124791d4b9446920c12b37c5))
* **deps:** update dependency guzzlehttp/guzzle to v7.10.0 ([#1253](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1253)) ([61ca417](https://github.com/Vatsim-Scandinavia/controlcenter/commit/61ca417f72837dac1caa41da1c75791336aa14d0))
* **deps:** update dependency laravel/framework to v12.25.0 ([#1248](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1248)) ([06562cb](https://github.com/Vatsim-Scandinavia/controlcenter/commit/06562cb26814118907daf0c8ea1e23404c715bcb))
* **deps:** update dependency phpunit/phpunit to v11.5.34 ([#1250](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1250)) ([893d475](https://github.com/Vatsim-Scandinavia/controlcenter/commit/893d475c7ddc504fc916ff5c63cd093ae75e3cb8))
* **deps:** update dependency vite to v7.1.3 ([#1249](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1249)) ([e097973](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e09797399c03aebdc97978245bedc706c0bfc123))
* **deps:** update dependency vue to v3.5.19 ([#1252](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1252)) ([3436915](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3436915b7996a4b206d0270a90310102b8b0f19d))
* **deps:** update mlocati/php-extension-installer docker tag to v2.9.5 ([#1247](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1247)) ([df41455](https://github.com/Vatsim-Scandinavia/controlcenter/commit/df414551fe68c89a6b449259d5d11711ab58c6f3))

## [6.3.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.3.0...v6.3.1) (2025-08-17)


### Bug Fixes

* respect grace period in atc activity reminder ([c104dc1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c104dc1351ed94520476d5b27173b956403093f4))

## [6.3.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.2.5...v6.3.0) (2025-08-17)


### Features

* decimals if atc hours &lt; 10 hours ([0073907](https://github.com/Vatsim-Scandinavia/controlcenter/commit/007390771777e572cd375c33073e88d7b9dedcfa)), closes [#1231](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1231)
* inactivity reminder mail ([#1245](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1245)) ([f07a9c5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f07a9c520942b92ce309a46e04224a344647db88))


### Bug Fixes

* api/users returning null when division mode is on ([#1222](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1222)) ([ffc23d4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ffc23d4f3172b817632ec37ec5e8327a4b35968f))
* Avoid exposing php version ([#1234](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1234)) ([eebf8ba](https://github.com/Vatsim-Scandinavia/controlcenter/commit/eebf8ba242fc21ed34b2510897181b683053a4a4))
* **deps:** update dependency @fortawesome/fontawesome-free to v7 ([#1243](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1243)) ([d85dad2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d85dad2486dcc23bd4c913a7fd53b5aa77cf3835))
* **deps:** update dependency @vitejs/plugin-vue to v6 ([#1218](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1218)) ([7354204](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7354204082bdaeb9fe560f136cf8caec8cc61f19))
* **deps:** update dependency vite to v7 ([c178d69](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c178d69569637a9decf3cacc428408da997dc606))
* **docs:** corrected readme ([c57e698](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c57e698c288f6fd2db769879244a9df290888c3e))
* first month in 6 month graphs not fetching all days ([0bb2ba0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0bb2ba0a43060f9e3bb51e6586de1a3a78327a28)), closes [#1232](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1232)
* font awesome v7 update tweaks ([07c2c7d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/07c2c7d4867b8f79693deb105deb1b6c0b6cad37))


### Miscellaneous Chores

* **deps:** misc composer and npm updates ([66e6ea4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/66e6ea49689c0a2d86f2539d6bc93b37709cb26e))
* **deps:** update actions/checkout action to v5 ([#1241](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1241)) ([190f587](https://github.com/Vatsim-Scandinavia/controlcenter/commit/190f587334152a9616c25c0dbc8f15a748660acf))
* **deps:** update dependency barryvdh/laravel-debugbar to v3.16.0 ([#1238](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1238)) ([dfb302d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/dfb302d9e8b4aad645b2c686bcb6de87b8045a7b))
* **deps:** update dependency bootstrap-table to v1.24.2 ([#1235](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1235)) ([5318ee0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5318ee03042f166fe8fcfb1eef4812a52ab1c60c))
* **deps:** update dependency core-js to v3.45.0 ([#1229](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1229)) ([78b83bc](https://github.com/Vatsim-Scandinavia/controlcenter/commit/78b83bc8e819ca675bcbdc572584f78f73314b26))
* **deps:** update dependency laravel/framework to v12.24.0 ([#1230](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1230)) ([bf94f8e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bf94f8e2686190c8ed247d225102367d865ca764))
* **deps:** update dependency laravel/pint to v1.24.0 ([#1226](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1226)) ([81a4c4d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/81a4c4d7ea8555c60c6388f87b4e4d0738f9a4be))
* **deps:** update dependency league/commonmark to v2.7.1 ([#1236](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1236)) ([48ab9a7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/48ab9a7050b47f91475c99452ac74d9c16ea0311))
* **deps:** update dependency nunomaduro/collision to v8.8.2 ([#1219](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1219)) ([8be2a2f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8be2a2f15fb6fac45715bc90c8992816758cda88))
* **deps:** update dependency phpunit/phpunit to v11.5.33 ([#1220](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1220)) ([1396132](https://github.com/Vatsim-Scandinavia/controlcenter/commit/13961327cfd71d42b9fac955deb7fb4b4eee3d65))
* **deps:** update dependency sass to v1.90.0 ([#1239](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1239)) ([ec5975a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ec5975af5a8a69039ced3e51e2d5b2008d12b9e2))
* **deps:** update dependency sentry/sentry-laravel to v4.15.1 ([#1223](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1223)) ([eaed39c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/eaed39c27f6cff02e8ab968894fee41956db5bf1))
* **deps:** update dependency vue to v3.5.18 ([#1237](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1237)) ([8023557](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8023557d5708f32c1c90574bc7faa620c2192081))
* **deps:** update docker.io/library/mariadb docker tag to v12 ([#1242](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1242)) ([bcfa35f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bcfa35f95eb1692007b6650caa1a61750b928796))
* **deps:** update docker.io/library/php docker tag to v8.4.11 ([#1224](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1224)) ([7b15122](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7b151226c3ad7303c4297babc78f5777512db23a))
* **deps:** update docker.io/library/redis docker tag to v8.2 ([#1240](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1240)) ([8f315a1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8f315a1d3bcb7d7b8b3fa8864913552d9f93ea39))
* **deps:** update mlocati/php-extension-installer docker tag to v2.9.0 ([#1225](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1225)) ([8a70eb7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8a70eb778c9932e34608023f2bf043fa366f785b))
* **deps:** updated node in scripts ([72e115c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/72e115c0762f1c1d6da62b982e9b8c508aba9800))

## [6.2.5](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.2.4...v6.2.5) (2025-06-22)


### Bug Fixes

* reports not working due to month overflow ([41481ab](https://github.com/Vatsim-Scandinavia/controlcenter/commit/41481abdbf3cce9ac95d5e9e13413af8d9552895))


### Miscellaneous Chores

* **deps:** misc updates ([d6f7efb](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d6f7efbed801f78d2e015295f5498855a58c4537))
* **deps:** update dependency bootstrap to v5.3.7 ([#1216](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1216)) ([07a878c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/07a878ce553c37c9c741c15aee4ff28a68d57f6f))
* **deps:** update dependency chart.js to v4.5.0 ([#1215](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1215)) ([e9f6396](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e9f63963ff1efd5b68f65c4ffa7c4e19944e707a))
* **deps:** update dependency core-js to v3.43.0 ([#1213](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1213)) ([b3a4398](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b3a4398f696b425db83a42210e9e709bae6cdf22))
* **deps:** update dependency laravel-vite-plugin to v1.3.0 ([#1206](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1206)) ([7993045](https://github.com/Vatsim-Scandinavia/controlcenter/commit/799304550a0c8e7dea811591b05d9e9cd830edc5))
* **deps:** update dependency laravel/framework to v12.16.0 ([#1199](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1199)) ([3a11340](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3a113406ab7e7fd7436be688b21984c82fdf5ca3))
* **deps:** update dependency laravel/framework to v12.19.3 ([#1207](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1207)) ([a0c77e3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a0c77e3bd789597829b2a1fa7a8da27294a823b0))
* **deps:** update dependency nunomaduro/collision to v8.8.1 ([#1214](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1214)) ([308beb5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/308beb54f7884ed9fdaa3d25e05d9b230bd5742c))
* **deps:** update dependency phpunit/phpunit to v11.5.24 ([#1211](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1211)) ([be5a19e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/be5a19e250179d77798f5b26b14c30b5f0a3f895))
* **deps:** update dependency sass to v1.89.2 ([#1202](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1202)) ([905ca42](https://github.com/Vatsim-Scandinavia/controlcenter/commit/905ca42a48d1d806468baf672dc9b27695552fdc))
* **deps:** update dependency sentry/sentry-laravel to v4.15.0 ([#1205](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1205)) ([73f3e23](https://github.com/Vatsim-Scandinavia/controlcenter/commit/73f3e23abbebeb1733f5377208c9bf1af2f742d0))
* **deps:** update dependency vue to v3.5.16 ([#1200](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1200)) ([78925f4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/78925f441a71676feefb86abd4be565b5ca13299))
* **deps:** update dependency vue to v3.5.17 ([#1217](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1217)) ([cd00843](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cd00843eecc2ae67061eca854e012b3c02262e62))
* **deps:** update docker.io/library/php docker tag to v8.4.8 ([#1212](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1212)) ([7aa73fe](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7aa73fe91aa6bb91aa674fecb6d2f929f4123689))
* **deps:** update mlocati/php-extension-installer docker tag to v2.8.1 ([#1210](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1210)) ([496c67d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/496c67d585352a72bd7052f7ec42b49bc1b6985e))
* update docs python to 3.13 or greater ([#1209](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1209)) ([5124769](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5124769960d509f7641d4d43c0caa45720d6a164))

## [6.2.4](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.2.3...v6.2.4) (2025-05-27)


### Bug Fixes

* mentors couldn't see all their reports ([e888e62](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e888e623c745b897aa7fcc57571c0aa67bfae6bd))


### Miscellaneous Chores

* **deps:** update dependency vue to v3.5.15 ([#1197](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1197)) ([946fbce](https://github.com/Vatsim-Scandinavia/controlcenter/commit/946fbcea0aef04a2ffb7a29281821d121511e0be))

## [6.2.3](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.2.2...v6.2.3) (2025-05-23)


### Bug Fixes

* mentor can't see all of own reports ([b26f0b3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b26f0b34b1bf14fb9524c4836d1944e7e75d493a)), closes [#1196](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1196)
* quick search enter shortcut ([79affe5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79affe5fbb3834e96c72eee3d25477024279ed8e))


### Miscellaneous Chores

* **deps:** update dependency laravel/framework to v12.15.0 ([#1194](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1194)) ([d844787](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d8447879a71832d5ecd4a79502cabb3a674502f5))
* **deps:** update dependency phpunit/phpunit to v11.5.21 ([#1195](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1195)) ([0441c2b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0441c2b89b48c641618e90fcea199d274b9e6bfe))

## [6.2.2](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.2.1...v6.2.2) (2025-05-16)


### Bug Fixes

* allow vatsca.local for login tests ([a466900](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a4669002c10bdefb658b062417c7b0177552f5e4))
* atc hour counte by respecting throttle ([cf46918](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cf46918a61b2e5fd87e097d6b8293055d8221177))
* fallback for unknown waiting times in emails ([2ede745](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2ede74558da24fbe16987336987f61a97eab18ab))
* in user's report index only show reports viewer is allowed to see ([56f6101](https://github.com/Vatsim-Scandinavia/controlcenter/commit/56f6101ef20617dc0caae47be63fdfe8a0aea52b))
* moved atc hour cron earlier ([1e7a020](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1e7a02060a37d63bab63240e990dba1757184ceb))
* only allow students connected to division to get active ([7e937a4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7e937a4402604f72572b742373b4a2780aad5fb8))
* only count active and associated controller hours ([a4d1e68](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a4d1e68d04faa44a7f123be3f94612ad446198d9))


### Miscellaneous Chores

* **deps:** misc npm updates ([ce6afd3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ce6afd3478c2e074070429c52d4694dfdf7acc7b))
* **deps:** update dependency @vitejs/plugin-vue to v5.2.4 ([#1181](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1181)) ([8345e61](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8345e6183828633bac173471ef4664d3e398c269))
* **deps:** update dependency barryvdh/laravel-debugbar to v3.15.4 ([#1171](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1171)) ([fda834e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fda834ebc6d044b7cb13eac0cce73c69c7f36cea))
* **deps:** update dependency bootstrap to v5.3.6 ([#1169](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1169)) ([6c61d68](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6c61d6867ba1c084942c7e43c97a37d3abd42cdb))
* **deps:** update dependency chart.js to v4.4.9 ([#1175](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1175)) ([5f7ef21](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5f7ef21a4ea16e0e67bdfd1a9a1c7509abcd30e4))
* **deps:** update dependency core-js to v3.42.0 ([#1185](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1185)) ([b362ecb](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b362ecbd11611712c984ceb5801c06a1cab07e97))
* **deps:** update dependency guzzlehttp/guzzle to v7.9.3 ([#1164](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1164)) ([88a46f4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/88a46f466ae62bea1463d7716c238885c3445bce))
* **deps:** update dependency laravel/pint to v1.22.0 ([#1172](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1172)) ([d35c9b9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d35c9b98be0ea5e534745ace5ad401545ca13db0))
* **deps:** update dependency laravel/pint to v1.22.1 ([#1183](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1183)) ([bf0b06c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bf0b06ca2d07008eb7dde5155d758083a5468d83))
* **deps:** update dependency league/commonmark to v2.7.0 [security] ([#1180](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1180)) ([b50194d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b50194d841180f7c6fc9996cc038e9b71f223466))
* **deps:** update dependency nunomaduro/collision to v8.8.0 ([#1186](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1186)) ([30a5d88](https://github.com/Vatsim-Scandinavia/controlcenter/commit/30a5d8826c921171a096b55cd9a4e3810aec4248))
* **deps:** update dependency phpunit/phpunit to v11.5.20 ([#1161](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1161)) ([4b7f46d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4b7f46dd51b14289dac4cc67eab7e7980e655154))
* **deps:** update dependency sass to v1.89.0 ([#1167](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1167)) ([00f6684](https://github.com/Vatsim-Scandinavia/controlcenter/commit/00f66847e7f1fd5f56afe0c8a872f7bd04b20810))
* **deps:** update dependency spatie/laravel-login-link to v1.6.3 ([#1165](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1165)) ([064e0cc](https://github.com/Vatsim-Scandinavia/controlcenter/commit/064e0cc7a166bf61546e47bcaf760cb0eda0e9f3))
* **deps:** update dependency vite to v6.2.7 [security] ([#1163](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1163)) ([5635945](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5635945383f44b7e6489a935fc2a575dd9ddcd94))
* **deps:** update dependency vite to v6.3.5 ([#1187](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1187)) ([81fd997](https://github.com/Vatsim-Scandinavia/controlcenter/commit/81fd9976408f1f0a64bef888baeed8bb4e7f82e9))
* **deps:** update dependency vue to v3.5.14 ([#1184](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1184)) ([3dda74a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3dda74a8ae035891f07aed27a7b2486f545a8a83))
* **deps:** update docker.io/library/php docker tag to v8.3.21 ([6549f7d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6549f7d3b1be4326f5608a750d9597dd2d0448c5))
* **deps:** update docker.io/library/redis docker tag to v8 ([#1189](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1189)) ([ea07841](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ea078419beb5d08fdca8dba071a79a4168ef2452))
* **deps:** update mlocati/php-extension-installer docker tag to v2.7.31 ([#1170](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1170)) ([f63558a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f63558a9b336d352457d3002ebfe9ebe03dda62d))
* **deps:** update mlocati/php-extension-installer docker tag to v2.7.34 ([#1190](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1190)) ([c965480](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c965480b8d8b8a5fba39b75555cb064756b4b805))
* **deps:** update node.js to v23.11.1 ([#1168](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1168)) ([18d8e90](https://github.com/Vatsim-Scandinavia/controlcenter/commit/18d8e9034818395ac263635e44498c8d6fa7552b))

## [6.2.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.2.0...v6.2.1) (2025-03-23)


### Bug Fixes

* lint ([d7d4b48](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d7d4b485ae5ae08081c5c168964f02b7812fef08))
* linting ([27e0520](https://github.com/Vatsim-Scandinavia/controlcenter/commit/27e0520222264ed7560769107da2b0c2eb0682bd))
* missing auth for feedback index ([5e93eb8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5e93eb8d4f31aa263311eb24a4ed6e428acc7611)), closes [#1145](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1145)


### Miscellaneous Chores

* **deps:** misc minor updates ([02ac28d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/02ac28d028e32e049f8decbc2014f79487ca5a57))
* **deps:** update dependency @vitejs/plugin-vue to v5.2.3 ([#1146](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1146)) ([ee16ab3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ee16ab31c78802e9f2eeacac253fc786f8d2c482))
* **deps:** update dependency anlutro/l4-settings to v1.4.2 ([#1147](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1147)) ([96169e6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/96169e6ee1a15fe2567f94cf02fbaea623393a28))
* **deps:** update dependency barryvdh/laravel-debugbar to v3.15.2 ([#1151](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1151)) ([3d7158a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3d7158afdafde0229905f747339d3d036e800883))
* **deps:** update dependency bootstrap-table to v1.24.1 ([2bcc975](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2bcc975d1348429bcef0959f58bfbb5b5e492beb))
* **deps:** update dependency chart.js to v4.4.8 ([#1141](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1141)) ([c4bb273](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c4bb2733826829a313b17183aea479317d9b6224))
* **deps:** update dependency core-js to v3.41.0 ([#1153](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1153)) ([91b055d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/91b055dc2e4c1b7a5fc5a26b7f9587a1ccd4d1eb))
* **deps:** update dependency easymde to v2.20.0 ([#1154](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1154)) ([7e3e785](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7e3e785b4f3bb7352764b80fb3eaeae693f78939))
* **deps:** update dependency graham-campbell/markdown to v16 ([#1159](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1159)) ([301f1ff](https://github.com/Vatsim-Scandinavia/controlcenter/commit/301f1ff62962acb24f766cf1aa2107e78ee1f1f4))
* **deps:** update dependency laravel/framework to v11.44.1 [security] ([#1142](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1142)) ([c6a5a67](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c6a5a672eb350391afa1338e41c6c5f75fbc08be))
* **deps:** update dependency laravel/pint to v1.21.2 ([#1156](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1156)) ([e686629](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e6866299998b2a5fd7aab7b9b7edc609c0a4376a))
* **deps:** update dependency laravel/tinker to v2.10.1 ([#1130](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1130)) ([77e4acd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/77e4acd019fab712ee12a08d52494ff42d946eb8))
* **deps:** update dependency laravel/ui to v4.6.1 ([#1131](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1131)) ([1f18965](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1f18965fad823a38dd798a68c0048f1ccba9c9eb))
* **deps:** update dependency league/oauth2-client to v2.8.1 ([#1148](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1148)) ([d83f98d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d83f98dcce1d7b19b57e2904259c3bb5534de40c))
* **deps:** update dependency nunomaduro/collision to v8.7.0 ([#1157](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1157)) ([3be0caa](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3be0caa0103c8eadb7a3f31dc138256e45c3cf1b))
* **deps:** update dependency phpunit/phpunit to v11.5.14 ([#1132](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1132)) ([c1d87c0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c1d87c07b9eb3e1b21eafef552bee2d61ee4e1a4))
* **deps:** update dependency sentry/sentry-laravel to v4.13.0 ([#1137](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1137)) ([4e9edf5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4e9edf51c4e2b06e0d229cdf6d3e4d651167f85e))
* **deps:** update dependency spatie/laravel-ignition to v2.9.1 ([#1149](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1149)) ([34ed276](https://github.com/Vatsim-Scandinavia/controlcenter/commit/34ed2769d761504d8d7572b426018c6a530edc23))
* **deps:** update dependency spatie/laravel-login-link to v1.6.1 ([#1150](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1150)) ([770db43](https://github.com/Vatsim-Scandinavia/controlcenter/commit/770db43a25a00cbed88a71fdac1340de46f5585f))
* **deps:** update dependency vite to v6.x ([7143f4f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7143f4fa228a99184e8e2ec734d56d6452ffd4b1))
* **deps:** update mlocati/php-extension-installer docker tag to v2.7.28 ([#1136](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1136)) ([9d4820d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9d4820d5d31f0f287a5bf6c84c6f8f93e3aaf89f))
* **deps:** update node.js to v23.10.0 ([#1158](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1158)) ([01af842](https://github.com/Vatsim-Scandinavia/controlcenter/commit/01af8424442aaa9b5302a741c01db134b5ca48f5))
* **docs:** updated division who use CC ([1e09449](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1e09449421139df4ba76fe050c33592858c87d12))
* **docs:** updated readme ([237cf63](https://github.com/Vatsim-Scandinavia/controlcenter/commit/237cf6352a429f9e4fa911bbf88af46a7651f452))

## [6.2.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.1.1...v6.2.0) (2025-01-26)


### Features

* division support ([6c7155d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6c7155d6b718695d9f5383b61a19bd3d3c7842a3))
* Support PostgreSQL database ([#1125](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1125)) ([faae696](https://github.com/Vatsim-Scandinavia/controlcenter/commit/faae696343384d41b00f5ca430c20fd2eea103a8))


### Bug Fixes

* **api:** multiple subdiv config now returns all users ([5754ec2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5754ec277c5d8361290988a13a89fd5a295fabf5))
* **docs:** Correct table header on division position table ([#1119](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1119)) ([e55f3d5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e55f3d52cd5ff832db9c53c7255c07ae5ccf62bf))
* move VATSIM Auth daily call to morning ([af1d3ad](https://github.com/Vatsim-Scandinavia/controlcenter/commit/af1d3ad964f505fd999937047a45bbcf0cf5a049))
* other user index logic ([f73b8e9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f73b8e9b76b821c0fb73b02ac741da96ff918e09))
* report archive text alignment ([7b97c6b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7b97c6b347a9b901f78463b0b1d2632b31c72ca9)), closes [#1107](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1107)
* saving settings ([bb47e08](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bb47e0889594c46e81fa7eb3b25154937e9ba80a))
* training report drafts no longer create activity log ([fc815e6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fc815e6c8ba3b45e6c8a89984e6680c8869eb85f)), closes [#1113](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1113)


### Miscellaneous Chores

* **deps:** misc dependency updates ([58e08c6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/58e08c6ca3fc3560fa172749d0f5c53976ca20e0))
* **deps:** pint & other dependency upgrades ([9c183f8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9c183f81872f65b18b80e9378bbc453e77846dc6))
* **deps:** update dependency core-js to v3.40.0 ([#1111](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1111)) ([ffa034e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ffa034e8f8a73c6e48e54a940203e08e95eaf49c))
* **deps:** update dependency laravel-vite-plugin to v1.2.0 ([#1123](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1123)) ([9b1d0d3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9b1d0d3d09bae09bc9e0b12e4af990a76af363c2))
* **deps:** update dependency laravel/framework to v11.37.0 ([#1108](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1108)) ([759ac16](https://github.com/Vatsim-Scandinavia/controlcenter/commit/759ac1658190bcc82e3676fea5dd48976bcd10ac))
* **deps:** update dependency laravel/framework to v11.40.0 ([#1118](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1118)) ([c43f82e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c43f82e880d0564accfd3b0cad5d1b212dfbee64))
* **deps:** update dependency laravel/pint to v1.20.0 ([#1105](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1105)) ([25bea5a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/25bea5a876e40b06c043bf7ff7ff2845b1330141))
* **deps:** update dependency league/commonmark to v2.6.1 ([#1104](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1104)) ([5aa63be](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5aa63bee1acf6b27449e67a13b076a8a446b00ce))
* **deps:** update dependency nunomaduro/collision to v8.6.1 ([#1129](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1129)) ([c9910e7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c9910e7a86d5bdf3d596ec4e099deed2043fa0b8))
* **deps:** update dependency phpunit/phpunit to v11.5.3 ([#1115](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1115)) ([557050a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/557050a4ebdcc5c11ca5aa71b6cce3c6caf6c5d4))
* **deps:** update dependency sentry/sentry-laravel to v4.11.0 ([#1127](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1127)) ([9247bd6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9247bd657680172d75fdf3d19d7521687b243987))
* **deps:** update dependency vite to v5.4.12 [security] ([#1124](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1124)) ([3b0698d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3b0698d6ae2c624ee4b2529095aa69343193831f))
* **deps:** update dependency vite to v5.4.14 ([#1122](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1122)) ([8cd7d1f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8cd7d1f33cc3e6b3cc66fb54e613feff239b7020))
* **deps:** update mlocati/php-extension-installer docker tag to v2.7.12 ([#1110](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1110)) ([9160092](https://github.com/Vatsim-Scandinavia/controlcenter/commit/91600923e67adfedd6803ac0d65d894e3d651da4))
* **deps:** update mlocati/php-extension-installer docker tag to v2.7.13 ([3200c95](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3200c956b730889cef235bb41e03d5f4a5f307b6))
* **deps:** update mlocati/php-extension-installer docker tag to v2.7.14 ([#1116](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1116)) ([3200c95](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3200c956b730889cef235bb41e03d5f4a5f307b6))
* **deps:** update mlocati/php-extension-installer docker tag to v2.7.14 ([#1128](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1128)) ([e16d34c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e16d34cbe0d1b8a5275607204ce6090940ee8a48))
* **deps:** update node.js to v23.6.0 ([#1112](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1112)) ([bcd6051](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bcd6051c47f9a0aa035f04972171c21ddf92f154))
* **deps:** update node.js to v23.6.1 ([#1126](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1126)) ([6cbf090](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6cbf090352edfa0b659321e3565e1213c88951e3))

## [6.1.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.1.0...v6.1.1) (2024-12-27)


### Bug Fixes

* reverted bootstrap-table dep to fix cookie error ([c465f55](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c465f554d4adfa8377c8b1e7b5e0a858c3899534))

## [6.1.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.0.6...v6.1.0) (2024-12-27)


### Features

* **api:** added list of active areas ([e78902b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e78902b7ab0d5cf28810c6c79d32f9e48d7e1643))
* completed training area specific notification ([dcd1a5a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/dcd1a5ab08b7afb4e341d3e32e12d967ede85a96)), closes [#1061](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1061)


### Bug Fixes

* added checkmark icon to success messages ([7a8b22d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7a8b22d3b904fa3b6a7432c0fae095f4e55c5e78))
* added spinner for exam publish btn ([061bdfe](https://github.com/Vatsim-Scandinavia/controlcenter/commit/061bdfe4b2b15c1addb906e3a1f8d1e312e44bd1)), closes [#1085](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1085)
* bug in Laravel Symfony Mailer ([05f7013](https://github.com/Vatsim-Scandinavia/controlcenter/commit/05f7013283e2a62a32bf833dcae1c060061cb3b1))
* double submission of training update ([92925bb](https://github.com/Vatsim-Scandinavia/controlcenter/commit/92925bb85d44caa49f0c293d98def8a33096cbd7)), closes [#1061](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1061)
* highlighted today in bookings ([013b638](https://github.com/Vatsim-Scandinavia/controlcenter/commit/013b638b5f6231b5a4450bffba7fca89962eb9e1))


### Miscellaneous Chores

* **deps:** update dependency @fortawesome/fontawesome-free to v6.7.2 ([#1094](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1094)) ([05a23af](https://github.com/Vatsim-Scandinavia/controlcenter/commit/05a23af5c636b29bc4dccf4e097b9a98af7d8f17))
* **deps:** update dependency barryvdh/laravel-debugbar to v3.14.10 ([#1100](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1100)) ([056443f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/056443fa6a45ee4dab7b6b3f7af53eeee141af3b))
* **deps:** update dependency bootstrap-table to v1.24.0 ([#1099](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1099)) ([2504565](https://github.com/Vatsim-Scandinavia/controlcenter/commit/25045655bb1f9e58395e0cdb331d6dbc8bc0d991))
* **deps:** update dependency chart.js to v4.4.7 ([#1075](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1075)) ([4c5089e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4c5089e328646711c8537eb902f4026bb8ff990f))
* **deps:** update dependency laravel-vite-plugin to v1.1.1 ([#1078](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1078)) ([7156971](https://github.com/Vatsim-Scandinavia/controlcenter/commit/71569712154e73db30575d78e0d224fb47186563))
* **deps:** update dependency laravel/framework to v11.36.1 ([#1089](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1089)) ([0c910bf](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0c910bf1d87624e9301bd1abe02c870460891d35))
* **deps:** update dependency league/commonmark to v2.6.0 ([#1082](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1082)) ([e3e9ae0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e3e9ae0f958c8092d397593887c7124ca6a96fbf))
* **deps:** update dependency league/oauth2-client to v2.8.0 ([#1091](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1091)) ([cca365a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cca365a2f6b054f07fe9dec62e4dbbfd66c00ad6))
* **deps:** update dependency phpunit/phpunit to v11.5.0 ([#1079](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1079)) ([d624f73](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d624f73326e2da92a7acaeba20ef46df4982ca8e))
* **deps:** update dependency phpunit/phpunit to v11.5.2 ([#1092](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1092)) ([3b378f3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3b378f35bb09c8d902a59197478cde3716ceb816))
* **deps:** update dependency sentry/sentry-laravel to v4.10.2 ([#1095](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1095)) ([4cebdec](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4cebdec9e29e48efb76c4a146550aaae4db122c6))
* **deps:** update dependency spatie/laravel-ignition to v2.9.0 ([#1076](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1076)) ([6f75354](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6f753541e543a83b250d679dbac45b39dfa79c4e))
* **deps:** update dependency spatie/laravel-login-link to v1.5.2 ([#1086](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1086)) ([2f8a82f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2f8a82f04809038d6e9f72e701a179063ce1047f))
* **deps:** update dependency spatie/laravel-login-link to v1.6.0 ([#1101](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1101)) ([fce1592](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fce15929ae9b16c56248b158997fa2717085a56c))
* **deps:** update mlocati/php-extension-installer docker tag to v2.7.8 ([#1088](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1088)) ([2f9c9fe](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2f9c9fe511ada0e7af5875bab3e7f78dd3958fee))
* **deps:** update node.js to v23.5.0 ([#1090](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1090)) ([fbb7bc7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fbb7bc7c95ce6651908c022e68a849ae2ce73f7a))
* **deps:** updated install-npm to node 23.x ([1d03525](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1d03525314341d0d58a81a7e380bb7853a02bf33))

## [6.0.6](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.0.5...v6.0.6) (2024-11-30)


### Bug Fixes

* introduced caching ([3b3644a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3b3644acfbc29fb815b5618f806a685340a4ef8e))


### Miscellaneous Chores

* **deps:** misc updates ([e5a1bc0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e5a1bc02929741d0322dfad9aa3493651027a90b))
* **deps:** update dependency @fortawesome/fontawesome-free to v6.7.1 ([#1068](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1068)) ([a73dead](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a73deadfa5a3c8b10ce8bd98f53ebb5615e933d1))
* **deps:** update dependency @vitejs/plugin-vue to v5.2.1 ([#1057](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1057)) ([c1cf8c2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c1cf8c2950b08d9ee567c1a8b87cb0c9b92a1273))
* **deps:** update dependency barryvdh/laravel-debugbar to v3.14.9 ([#1064](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1064)) ([eb6f233](https://github.com/Vatsim-Scandinavia/controlcenter/commit/eb6f233a6c1b9df45b29b4c9dc9faaf758265169))
* **deps:** update dependency chart.js to v4.4.6 ([#1044](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1044)) ([7e9db1e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7e9db1e682bb9cca6c1b601d1bfaf0ba9536072f))
* **deps:** update dependency core-js to v3.39.0 ([#1052](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1052)) ([01b4b46](https://github.com/Vatsim-Scandinavia/controlcenter/commit/01b4b46312c4ac7cf711cd4afdd0ec3f6222e0cc))
* **deps:** update dependency fakerphp/faker to v1.24.1 ([#1056](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1056)) ([a055b5c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a055b5cc349afae289d7a78fe94bb4d5e07a329a))
* **deps:** update dependency laravel-vite-plugin to v1.0.6 ([#1065](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1065)) ([9e8905e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9e8905e77ed8c1d562a0b9c7a4373b5c7606bbee))
* **deps:** update dependency laravel/framework to v11.31.0 [security] ([#1059](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1059)) ([962e44c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/962e44c779cafafe45a39aabd344d2debeb352c9))
* **deps:** update dependency laravel/framework to v11.34.2 ([#1069](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1069)) ([84d2142](https://github.com/Vatsim-Scandinavia/controlcenter/commit/84d2142a27fef5152fc0418643225110b683efc5))
* **deps:** update dependency laravel/pint to v1.18.3 ([#1066](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1066)) ([e955509](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e955509e6c0f9f867d72edfd3ccb1f61080f27cb))
* **deps:** update dependency laravel/ui to v4.6.0 ([#1070](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1070)) ([fa52a7e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fa52a7e104be04edc7f28856e6ef1425d5adccb8))
* **deps:** update dependency phpunit/phpunit to v11.4.4 ([#1039](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1039)) ([3ab4ae0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3ab4ae0ef581a075cdd3ddeefec1c8ef201a3110))
* **deps:** update dependency sentry/sentry-laravel to v4.10.1 ([#1054](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1054)) ([08972e1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/08972e1625715850c033362baf3edc1b72cdc6b9))
* **deps:** update dependency spatie/laravel-login-link to v1.4.0 ([#1055](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1055)) ([3757de3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3757de35814804db8b655f1223254950fc3b8952))
* **deps:** update dependency vite to v5.4.11 ([#1058](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1058)) ([46b77d6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/46b77d64b0f33c949e798b06232186c5715cd174))
* **deps:** update dependency vue to v3.5.13 ([#1067](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1067)) ([7b258d6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7b258d6ecb0e7e918983611dd4c8cf223bf40587))
* **deps:** update mlocati/php-extension-installer docker tag to v2.7.5 ([#1072](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1072)) ([d6fe59b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d6fe59bb5348ec41ba013de02221b54bc2bc3a98))
* **deps:** update node.js to v23.3.0 ([#1073](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1073)) ([f64523b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f64523bf94d50c5426ab9e17a1897c740395619a))

## [6.0.5](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.0.4...v6.0.5) (2024-10-26)


### Bug Fixes

* training activities merge quirk ([c4747ce](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c4747ce60e9b6ba7d576e269e2cb4160fea87c6d))


### Miscellaneous Chores

* **deps:** dependency updates ([60f5670](https://github.com/Vatsim-Scandinavia/controlcenter/commit/60f56708c1fac3d23cc621a3dbd7caa39b55cba5))
* **deps:** update docker.io/library/mysql docker tag to v9.1.0 ([#1047](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1047)) ([2e7fcfd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2e7fcfd9810528dacb35adae0f61d61192796e92))
* **deps:** update docker.io/library/php docker tag to v8.3.13 ([#1046](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1046)) ([8e3ae7b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8e3ae7bbfb39d0e367eb358262c3bd62eeeced05))
* **deps:** update mlocati/php-extension-installer docker tag to v2.6.1 ([#1034](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1034)) ([efe8d0d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/efe8d0d3cc9d4bdddec26e028131212ef808c9d6))
* **deps:** update node.js to v23 ([#1049](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1049)) ([ac6da68](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ac6da6812e469a1a30f720d363667bae6fedd9d4))
* **deps:** Updated to node v23 in theme building ([80470b8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/80470b8238a1a5c4835893f6c41caf163845a8cf))

## [6.0.4](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.0.3...v6.0.4) (2024-09-28)


### Bug Fixes

* duplicate feedbacks ([c1078d4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c1078d43b6c172032e115bddef13755bd24825ae))


### Miscellaneous Chores

* **deps:** update dependency barryvdh/laravel-debugbar to v3.14.2 ([#1024](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1024)) ([e29f4d4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e29f4d438861556d5e11411907bd5c1d23cbbfdc))
* **deps:** update dependency bootstrap-table to v1.23.4 ([#1023](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1023)) ([75b2c09](https://github.com/Vatsim-Scandinavia/controlcenter/commit/75b2c093973d08f624978b3bb1ef9b481ce8ac72))
* **deps:** update dependency laravel/framework to v11.25.0 ([#1028](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1028)) ([cc61dc3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cc61dc3899c394d94d13e29cf2357667b1e5a9fc))
* **deps:** update dependency laravel/pint to v1.18.1 ([#1030](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1030)) ([ce87349](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ce873495bca1adf7a7d0b93d364f2a4b200176ef))
* **deps:** update dependency laravel/tinker to v2.10.0 ([#1031](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1031)) ([a7e57e4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a7e57e46684bec7daea187031cf403499394dbcf))
* **deps:** update dependency phpunit/phpunit to v11.3.6 ([#1020](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1020)) ([90bfdf4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/90bfdf443fd571a0fd0bb3ec0a5a5c70f8aebca4))
* **deps:** update dependency sentry/sentry-laravel to v4.9.0 ([#1021](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1021)) ([e371300](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e371300adb130d2e083f24a6d087c82f57edf2eb))
* **deps:** update dependency vite to v5.4.8 ([#1025](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1025)) ([8609ff2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8609ff2da60bb91aa8cdf5480ffba20d8a8241f4))
* **deps:** update dependency vue to v3.5.10 ([#1026](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1026)) ([dd7cdaf](https://github.com/Vatsim-Scandinavia/controlcenter/commit/dd7cdaf10b5e814e597b81e3ace874ee7f649639))
* **deps:** update docker.io/library/php docker tag to v8.3.12 ([#1033](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1033)) ([6b52b6c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6b52b6cc159fadfaecb9472b35bdcdd1e63d2c9f))

## [6.0.3](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.0.2...v6.0.3) (2024-09-18)


### Bug Fixes

* VATEUD API exam types erroring user view ([f822629](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f822629974e690e671ba7f2c71880fe366128f17))


### Miscellaneous Chores

* **deps:** update dependency @vitejs/plugin-vue to v5.1.4 ([#1017](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1017)) ([0ed8f60](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0ed8f60e6c8eb32ef6f6225aebc326c33f826f08))
* **deps:** update node.js to v22.9.0 ([#1018](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1018)) ([d1e7436](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d1e7436f73547a0d3699da2682be6fb8a5baffaf))

## [6.0.2](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.0.1...v6.0.2) (2024-09-17)


### Bug Fixes

* server errors for OBS trying to apply ([3950aa2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3950aa29521eaa6e1db21eb27a314a5c5282521d))


### Miscellaneous Chores

* **deps:** update dependency vite to v5.4.6 ([#1014](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1014)) ([41e9659](https://github.com/Vatsim-Scandinavia/controlcenter/commit/41e96590fc7878c0ad1c542c887d6d4e728d3cbc))

## [6.0.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v6.0.0...v6.0.1) (2024-09-16)


### Bug Fixes

* server errors for OBS trying to apply ([07ce9f5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/07ce9f548f607a6cb0c543276f94e16049eca754)), closes [#1012](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1012)
* training reports in activity not filtering on area ([cb7ed6c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cb7ed6cb7f8337bd27ec6febdd1ca2b9f1535283)), closes [#1011](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1011)


### Miscellaneous Chores

* **deps:** update dependency vue to v3.5.6 ([#1013](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1013)) ([e403052](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e403052bfe1c6e3e14bb48a8765bace2068b1638))
* **docs:** added waiting_time to docs ([44b0bee](https://github.com/Vatsim-Scandinavia/controlcenter/commit/44b0bee34f875a5d3dfa18066e47d635bf9531d5))

## [6.0.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.3.2...v6.0.0) (2024-09-15)


### ⚠ BREAKING CHANGES

* **api:** The User API will now return facilities in "facility" array instead of "position" to match the recent rename.
* Facility list is now removed in favour of the previously released ATC Roster.
* Removed VATSIM API v1 support for member list. You must now hold a v2 key for this functionality.
* ENV file fallbacks are deprecated and removed. Please make sure you no longer use APP_OWNER/APP_OWNER_SHORT variables.
* Deprecated since CC v2.0.3 training policy functions are removed. Should not effect the average user.
* The legacy API endpoints are now fully deprecated and removed. Users must move over the the new /api/user endpoint instead.
* waiting times are now defined per area
* Link position mae to endorsement instead of boolean

### Features

* Add information that shortening solo endorsement sends it email to student ([#965](https://github.com/Vatsim-Scandinavia/controlcenter/issues/965)) ([5a37319](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5a37319f4f38e633867d679b1b48be80071aa276))
* Carbon v3 support ([5e2cb20](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5e2cb2056aea84560a603b95e8747d2befa8b717))
* login as functionality for local env ([a47166b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a47166b7622801fa2cef4cce15b1ddbb20f110d6))
* make atc roster single link in sidebar if only one area exists ([6eb3ee9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6eb3ee947578f74e3c62ec02ae9172eae20b581f)), closes [#906](https://github.com/Vatsim-Scandinavia/controlcenter/issues/906)
* public `api/positions` added ([53dd288](https://github.com/Vatsim-Scandinavia/controlcenter/commit/53dd28818277d4502ca5aaa02f281dca810fde0b)), closes [#989](https://github.com/Vatsim-Scandinavia/controlcenter/issues/989)
* solo creation validates with divisionApi ([de3e478](https://github.com/Vatsim-Scandinavia/controlcenter/commit/de3e478ef542ff57d3d5c82a48b6a61b93771ab2)), closes [#908](https://github.com/Vatsim-Scandinavia/controlcenter/issues/908)
* support for S3 storage ([#996](https://github.com/Vatsim-Scandinavia/controlcenter/issues/996)) ([1e20771](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1e2077114d62f5ba06b5ac9d31b792bef9d0e6ff))
* training activity report now includes reports ([b699d68](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b699d68348f7682a9d03b4664cc351e89615346e)), closes [#918](https://github.com/Vatsim-Scandinavia/controlcenter/issues/918)
* upgrade to Laravel 11 ([#952](https://github.com/Vatsim-Scandinavia/controlcenter/issues/952)) ([f7efdba](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f7efdba7e9930b0887f65fe96bd8e9747cec9568)), closes [#914](https://github.com/Vatsim-Scandinavia/controlcenter/issues/914)
* waiting times are now defined per area ([06a7d24](https://github.com/Vatsim-Scandinavia/controlcenter/commit/06a7d240ea6dd4a48a8797774dc65a93e30ece66)), closes [#919](https://github.com/Vatsim-Scandinavia/controlcenter/issues/919)


### Bug Fixes

* content loss warning when editing reports ([87bbcd8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/87bbcd8677564051718c52a887f6825740a497b5)), closes [#913](https://github.com/Vatsim-Scandinavia/controlcenter/issues/913)
* double mentors in mentor report ([336492a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/336492a2250cafa478301dab922e467039a92e03))
* inactivity warnings to observers on network ([5d4297d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5d4297d1f6bd4f0a1ebc519147af0682bf31169c)), closes [#910](https://github.com/Vatsim-Scandinavia/controlcenter/issues/910)
* Link position mae to endorsement instead of boolean ([5b26a37](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5b26a372fe7d65bcaf538b87eafd444a2d6ecb50)), closes [#885](https://github.com/Vatsim-Scandinavia/controlcenter/issues/885)
* made tasks quick add only show mods ([4017b73](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4017b736000c2518d2ab4268cfe02d1894b999f5)), closes [#973](https://github.com/Vatsim-Scandinavia/controlcenter/issues/973)
* mentor examination notification error if no mentors ([1cd3f08](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1cd3f086395e5d866d2c48b2a69fe46756160425))
* moved application hour counter to VATSIM API v2 ([f515767](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f5157674592dc61f0e107e91dde395a1f54bf357))
* passport causing log error each day ([ae037f7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ae037f788887e77c67f418bb64c0070e68e84262))
* placeholder for task recepient ([4405fae](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4405faebf930f2f9d4b244bc69b3aa9c8fbb057d))
* previous migrations acting up ([d860f20](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d860f2019d6e5e863eb96440ecdb2d69676a846d))
* set 10mb as max upload size per file ([5b51584](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5b51584012640abf42b51cace700c38f5dadfd97))
* show atc hours card instead of last training on mobile ([72a74a6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/72a74a667dfa1abebca95388d1d8723ed148f0d3)), closes [#997](https://github.com/Vatsim-Scandinavia/controlcenter/issues/997)
* task quickadd filter only on moderators+admins ([ef40a77](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ef40a77b7cce5743b9662a8ad8f82eaccc91cafe))


### Miscellaneous Chores

* **api:** Change `controllers` array to `roster_members` in division roster api ([#880](https://github.com/Vatsim-Scandinavia/controlcenter/issues/880)) ([a6e05af](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a6e05afb99e5e517e2d0436735fd2567acdc6d90))
* **api:** user api facility return name change ([da58f00](https://github.com/Vatsim-Scandinavia/controlcenter/commit/da58f001f3bb248d7cabed2c89c014cf786f1b47))
* **deps:** update dependency @vitejs/plugin-vue to v5.1.1 ([#966](https://github.com/Vatsim-Scandinavia/controlcenter/issues/966)) ([bd39e73](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bd39e7385fc3ab179adc8e61638af4de4e8d0275))
* **deps:** update dependency @vitejs/plugin-vue to v5.1.2 ([#976](https://github.com/Vatsim-Scandinavia/controlcenter/issues/976)) ([20285d4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/20285d4e8dff792d101283184e00ecd56240e638))
* **deps:** update dependency @vitejs/plugin-vue to v5.1.3 ([#1004](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1004)) ([cfcf2fc](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cfcf2fcc23cc3e174a76094cfc90f131411bc1c9))
* **deps:** update dependency bootstrap-table to v1.23.2 ([#971](https://github.com/Vatsim-Scandinavia/controlcenter/issues/971)) ([49cb75f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/49cb75f40f866bc8c5efb13eb3fe51b4aebb6be8))
* **deps:** update dependency chart.js to v4.4.4 ([#1001](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1001)) ([69eefb5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/69eefb53f8c2fcf770c66145bb7062c211007d3f))
* **deps:** update dependency core-js to v3.38.0 ([#980](https://github.com/Vatsim-Scandinavia/controlcenter/issues/980)) ([7977b36](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7977b36c745aa6bb6aa8a405394da7a5115cb748))
* **deps:** update dependency core-js to v3.38.1 ([#999](https://github.com/Vatsim-Scandinavia/controlcenter/issues/999)) ([30aa2ed](https://github.com/Vatsim-Scandinavia/controlcenter/commit/30aa2ed0ab4b2bc94084a6b9fc6b6a54980682c5))
* **deps:** update dependency guzzlehttp/guzzle to v7.9.2 ([#950](https://github.com/Vatsim-Scandinavia/controlcenter/issues/950)) ([503221d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/503221dcf797e532a02ba6c0faed7cc2cddd4754))
* **deps:** update dependency laravel/framework to v11.19.0 ([#967](https://github.com/Vatsim-Scandinavia/controlcenter/issues/967)) ([88c315e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/88c315e6c609e6440ce3215c417cfd80f2d58dd4))
* **deps:** update dependency laravel/framework to v11.20.0 ([#984](https://github.com/Vatsim-Scandinavia/controlcenter/issues/984)) ([7089111](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7089111600547ea58f9868ef8aaf155510e6d13a))
* **deps:** update dependency laravel/framework to v11.23.5 ([#1000](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1000)) ([5f9b4f4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5f9b4f4bffa5163a42b321930e4aa9f7084b025f))
* **deps:** update dependency laravel/pint to v1.17.0 ([c77ad87](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c77ad87f404e19f7542643b188c8523e9c5d9ca7))
* **deps:** update dependency laravel/pint to v1.17.1 ([#968](https://github.com/Vatsim-Scandinavia/controlcenter/issues/968)) ([e99b501](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e99b501b1e60d2de59a648a6efda580c956c84aa))
* **deps:** update dependency laravel/pint to v1.17.2 ([#981](https://github.com/Vatsim-Scandinavia/controlcenter/issues/981)) ([107a7e7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/107a7e73cb5e3e644b79ea7ca54737b3861bc153))
* **deps:** update dependency laravel/pint to v1.17.3 ([#1005](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1005)) ([ee1cf95](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ee1cf951f8aae82140fe1f250c1d1ffde071bf13))
* **deps:** update dependency league/commonmark to v2.5.1 ([#963](https://github.com/Vatsim-Scandinavia/controlcenter/issues/963)) ([e28a5bf](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e28a5bfadfa8c474ce284697f00d1fef126037ba))
* **deps:** update dependency nunomaduro/collision to v8.4.0 ([#979](https://github.com/Vatsim-Scandinavia/controlcenter/issues/979)) ([7902e92](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7902e92aec3deef6feffbd95608bc8f2572071eb))
* **deps:** update dependency phpunit/phpunit to v11.2.9 ([#974](https://github.com/Vatsim-Scandinavia/controlcenter/issues/974)) ([4100e89](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4100e89486b27adb5bdcc0dff9b44ff80e46776f))
* **deps:** update dependency phpunit/phpunit to v11.3.0 ([#978](https://github.com/Vatsim-Scandinavia/controlcenter/issues/978)) ([a709d4c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a709d4ce3463fa2e663abbb03e1c8c0cb07686be))
* **deps:** update dependency phpunit/phpunit to v11.3.5 ([#990](https://github.com/Vatsim-Scandinavia/controlcenter/issues/990)) ([3529f07](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3529f07be49d0288fed4527f99eb55de638c9ed3))
* **deps:** update dependency sass to v1.78.0 ([#1007](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1007)) ([791d717](https://github.com/Vatsim-Scandinavia/controlcenter/commit/791d717120af9d88c5cc946ca9e52c7e460c4b29))
* **deps:** update dependency spatie/laravel-login-link to v1.3.1 ([#987](https://github.com/Vatsim-Scandinavia/controlcenter/issues/987)) ([0ac13c6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0ac13c6d550fcd5151ded33e0e551c61e1841b91))
* **deps:** update dependency vite to v5.3.5 ([#970](https://github.com/Vatsim-Scandinavia/controlcenter/issues/970)) ([0a630b0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0a630b0ba3ad479c4afca2941dbae68bc9c4267a))
* **deps:** update dependency vite to v5.4.0 ([#988](https://github.com/Vatsim-Scandinavia/controlcenter/issues/988)) ([aa0fdfd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/aa0fdfd0b7ecebf079f220c4bba3c69379460edb))
* **deps:** update dependency vite to v5.4.5 ([#994](https://github.com/Vatsim-Scandinavia/controlcenter/issues/994)) ([62702a1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/62702a18e4c30950a812fd3c215a2b6aa54c09cc))
* **deps:** update dependency vue to v3.4.35 ([#947](https://github.com/Vatsim-Scandinavia/controlcenter/issues/947)) ([19b0fae](https://github.com/Vatsim-Scandinavia/controlcenter/commit/19b0faeff381e461551f97edd5f55ba136dc2892))
* **deps:** update dependency vue to v3.4.37 ([#982](https://github.com/Vatsim-Scandinavia/controlcenter/issues/982)) ([a943b10](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a943b1006c01bdf00ad2911c231e3460cf351356))
* **deps:** update dependency vue to v3.5.5 ([#993](https://github.com/Vatsim-Scandinavia/controlcenter/issues/993)) ([7a57bea](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7a57beac5f9e76bef6ddd58a649209f6ab8d4225))
* **deps:** update docker.io/library/mysql docker tag to v9.0.1 ([#964](https://github.com/Vatsim-Scandinavia/controlcenter/issues/964)) ([efd4e56](https://github.com/Vatsim-Scandinavia/controlcenter/commit/efd4e568d486e1d858b93ea0d355117ea1056ccb))
* **deps:** update docker.io/library/node docker tag to v22.6.0 ([#986](https://github.com/Vatsim-Scandinavia/controlcenter/issues/986)) ([958f837](https://github.com/Vatsim-Scandinavia/controlcenter/commit/958f83794cba557d0aa5058915543e58ab292780))
* **deps:** update docker.io/library/php docker tag to v8.3.10 ([#977](https://github.com/Vatsim-Scandinavia/controlcenter/issues/977)) ([aa8a6aa](https://github.com/Vatsim-Scandinavia/controlcenter/commit/aa8a6aaf06252fba8eb720444a34c03345d7aa09))
* **deps:** update docker.io/library/php docker tag to v8.3.11 ([#1006](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1006)) ([d5f4263](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d5f426330a828cb70f192418b6c82947ef3b789a))
* **deps:** update docker.io/library/redis docker tag to v7.4 ([#975](https://github.com/Vatsim-Scandinavia/controlcenter/issues/975)) ([55f1b2c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/55f1b2cc8ea105fe2cb0253488685023956c531a))
* **deps:** update mlocati/php-extension-installer docker tag to v2.3.2 ([#972](https://github.com/Vatsim-Scandinavia/controlcenter/issues/972)) ([2244709](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2244709a28258fc3626b5e52920a6d3943d56d56))
* **deps:** update mlocati/php-extension-installer docker tag to v2.3.5 ([#985](https://github.com/Vatsim-Scandinavia/controlcenter/issues/985)) ([8959ef2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8959ef2083f8cbae12a9891a47d8ca31663ecb63))
* **deps:** update mlocati/php-extension-installer docker tag to v2.5.0 ([#991](https://github.com/Vatsim-Scandinavia/controlcenter/issues/991)) ([3779b4c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3779b4c883f7551d70e33cfea2e4073de06471b0))
* **deps:** update node.js to v22.8.0 ([#1002](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1002)) ([4168f0b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4168f0b0e5d8511440c0a618001e0bf8251f4e58))
* env owner fallbacks are deprecated ([ddd72db](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ddd72db0ac8a58da7b79e5f3fc016e27a90981ff))
* facility list is removed ([dff7890](https://github.com/Vatsim-Scandinavia/controlcenter/commit/dff78902101b3b8c3173cf38d4971aa716a783e9))
* fixed booking and examination tests ([1374672](https://github.com/Vatsim-Scandinavia/controlcenter/commit/137467200949724ae9ab19411d0ce8b4e0343a10))
* position api doc ([e02ba71](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e02ba7142d1810435b6d01cbd5d197cb1620602f)), closes [#1003](https://github.com/Vatsim-Scandinavia/controlcenter/issues/1003)
* removed deprecated API endpoints ([3240851](https://github.com/Vatsim-Scandinavia/controlcenter/commit/32408514184fc97078ed4f499a1760a8066dcadc))
* removed deprecated training policy functions ([88e3a9c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/88e3a9cd62b6b49c6285f6e28e87f31eceb99556))
* removed unused model in training.index ([8449303](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8449303a799758eebbec7c869b8905ebf1f3c697))
* removed VATSIM API v1 support ([d208de3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d208de36b066ffb8dbc8dea8d9a832f368ff41a0))
* renamed MASC to FACILITY ([2d770c2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2d770c278042917377d38bc7832df2264252b90d))

## [5.3.2](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.3.1...v5.3.2) (2024-07-17)


### Bug Fixes

* ATC Roster table filtering displays "Visiting" option incorrectly ([6f83756](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6f83756006da8511887868b1afd8d9f28579b63e)), closes [#945](https://github.com/Vatsim-Scandinavia/controlcenter/issues/945)
* closing paused trainings marked it as paused again ([b5d6130](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b5d61301e0a57875f3cf83b282d0ca756a71521c)), closes [#909](https://github.com/Vatsim-Scandinavia/controlcenter/issues/909)
* eud core link visible for non-moderators ([7b866a7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7b866a72fa32f0dd72b53bf213c1a95a28953ef5)), closes [#907](https://github.com/Vatsim-Scandinavia/controlcenter/issues/907)
* html characters in comments breaking filters ([f0b4ac6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f0b4ac62313ed98a1a4f65c9110f3b38ae275956))


### Miscellaneous Chores

* **deps:** update dependency @fortawesome/fontawesome-free to v6.6.0 ([#944](https://github.com/Vatsim-Scandinavia/controlcenter/issues/944)) ([a0415db](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a0415db17b89e1baf9a5b31d0849d05f1314cab8))
* **deps:** update dependency bootstrap-table to v1.23.1 ([#942](https://github.com/Vatsim-Scandinavia/controlcenter/issues/942)) ([af65787](https://github.com/Vatsim-Scandinavia/controlcenter/commit/af657870a574a44fc64c5b4c3b12269389267e13))
* **deps:** update dependency sass to v1.77.8 ([#941](https://github.com/Vatsim-Scandinavia/controlcenter/issues/941)) ([562c33b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/562c33bcc7cd038cb0147ac244cba8f06fc9caf6))
* **deps:** update dependency vite to v5.3.4 ([#943](https://github.com/Vatsim-Scandinavia/controlcenter/issues/943)) ([075ea9e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/075ea9e945dea9da55ec31a1c9a581858939ce88))
* **deps:** update mlocati/php-extension-installer docker tag to v2.2.19 ([#939](https://github.com/Vatsim-Scandinavia/controlcenter/issues/939)) ([b3ce55f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b3ce55f51314d3fe285994b07fe4d784ede384a3))

## [5.3.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.3.0...v5.3.1) (2024-07-11)


### Bug Fixes

* table filters missing (dependency missing) ([cacc27b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cacc27bdcb5556fd7d96b7d0c1e54ddede44ff65)), closes [#937](https://github.com/Vatsim-Scandinavia/controlcenter/issues/937)


### Miscellaneous Chores

* **deps:** update dependency phpunit/phpunit to v10.5.27 ([#936](https://github.com/Vatsim-Scandinavia/controlcenter/issues/936)) ([0e19c8e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0e19c8e512bb0bcc483726e8640793e91310922a))

## [5.3.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.2.5...v5.3.0) (2024-07-10)


### Features

* api/bookings available publicly with limited data ([8c2cd11](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8c2cd114acd7d8de2a9af64aa0223e599baa7e78)), closes [#901](https://github.com/Vatsim-Scandinavia/controlcenter/issues/901)
* notify and attach exam report to mentors ([8d54c9b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8d54c9b62298150d1e034fb9ef7589785a843337)), closes [#915](https://github.com/Vatsim-Scandinavia/controlcenter/issues/915)
* open bookings api endpoint ([38bd8ae](https://github.com/Vatsim-Scandinavia/controlcenter/commit/38bd8ae87f4e343732719ad227116a795579eb79))
* pre-training completed state ([#920](https://github.com/Vatsim-Scandinavia/controlcenter/issues/920)) ([858edc8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/858edc8a1ecb527d89b58ac56f6658ff648c532f))


### Bug Fixes

* In mentor assigned email, change "you training" to "your training" ([#912](https://github.com/Vatsim-Scandinavia/controlcenter/issues/912)) ([d0d878e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d0d878e94915eec0fb0b48aed99fb3456f448263))
* mentors could read all attachments ([edad858](https://github.com/Vatsim-Scandinavia/controlcenter/commit/edad858ca1cc49f194f46c0252b23ba99046081f)), closes [#921](https://github.com/Vatsim-Scandinavia/controlcenter/issues/921)
* missing error handling on non-existent solo positions ([8752d99](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8752d99cbca445fd8e1cda40abdf499d998edceb)), closes [#911](https://github.com/Vatsim-Scandinavia/controlcenter/issues/911)


### Miscellaneous Chores

* **deps:** update dependency @vitejs/plugin-vue to v5.0.5 ([#922](https://github.com/Vatsim-Scandinavia/controlcenter/issues/922)) ([3d65081](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3d65081632cc4454140d262ca19b28a2c219b5c3))
* **deps:** update dependency anlutro/l4-settings to v1.4.1 ([#928](https://github.com/Vatsim-Scandinavia/controlcenter/issues/928)) ([137f535](https://github.com/Vatsim-Scandinavia/controlcenter/commit/137f5358a70626d01eab34c8962efa896d904534))
* **deps:** update dependency barryvdh/laravel-debugbar to v3.13.5 ([#895](https://github.com/Vatsim-Scandinavia/controlcenter/issues/895)) ([a72824d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a72824d534a20fb6d49b67fd5b3004e93f0bf75b))
* **deps:** update dependency bootstrap-table to v1.23.0 ([#929](https://github.com/Vatsim-Scandinavia/controlcenter/issues/929)) ([bb24a89](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bb24a895338d506b4de02f934ce4aa17bc7d8a5d))
* **deps:** update dependency chart.js to v4.4.3 ([#923](https://github.com/Vatsim-Scandinavia/controlcenter/issues/923)) ([cb5d873](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cb5d87314c04e8f2fa6013d8d82c37148e8f6d5e))
* **deps:** update dependency doctrine/dbal to v3.8.6 ([#924](https://github.com/Vatsim-Scandinavia/controlcenter/issues/924)) ([f91ec89](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f91ec891e44bb666b3e91ecffc023bc06638369c))
* **deps:** update dependency laravel-vite-plugin to v1.0.5 ([#925](https://github.com/Vatsim-Scandinavia/controlcenter/issues/925)) ([2b19ff7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2b19ff71bc387a6fb229d27a2c6b0d19ebcbacba))
* **deps:** update dependency laravel/framework to v10.48.16 ([#896](https://github.com/Vatsim-Scandinavia/controlcenter/issues/896)) ([537ef72](https://github.com/Vatsim-Scandinavia/controlcenter/commit/537ef72691f3eb287e3580b107852b0cd42a09f8))
* **deps:** update dependency laravel/ui to v4.5.2 ([#926](https://github.com/Vatsim-Scandinavia/controlcenter/issues/926)) ([a16b0af](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a16b0afea85c9ca46c1bbd7dcc42ce743d571745))
* **deps:** update dependency mockery/mockery to v1.6.12 ([#927](https://github.com/Vatsim-Scandinavia/controlcenter/issues/927)) ([f5d9bdd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f5d9bdd9f0bda0b3fe9c9427990b9a8a7bc2e1c3))
* **deps:** update dependency phpunit/phpunit to v10.5.26 ([#902](https://github.com/Vatsim-Scandinavia/controlcenter/issues/902)) ([cfb1ea4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cfb1ea42314b31dd2931a369ea7327e5931f541d))
* **deps:** update dependency sass to v1.77.7 ([#899](https://github.com/Vatsim-Scandinavia/controlcenter/issues/899)) ([e341abf](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e341abf59d20eaa4a4a9691e960bb5a9566ffb74))
* **deps:** update dependency spatie/laravel-ignition to v2.8.0 ([#905](https://github.com/Vatsim-Scandinavia/controlcenter/issues/905)) ([49e3fba](https://github.com/Vatsim-Scandinavia/controlcenter/commit/49e3fba148c5125223b6852941e94d51d40bc23e))
* **deps:** update dependency vite to v5.3.3 ([#904](https://github.com/Vatsim-Scandinavia/controlcenter/issues/904)) ([94225b9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/94225b920c78ebb69f9dfb1fbe5db271430979a2))
* **deps:** update dependency vue to v3.4.31 ([#903](https://github.com/Vatsim-Scandinavia/controlcenter/issues/903)) ([1fe5cc2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1fe5cc24043f071260e25ea7dd64c408c2dd5a2f))
* **deps:** update docker.io/library/mysql docker tag to v9 ([#933](https://github.com/Vatsim-Scandinavia/controlcenter/issues/933)) ([39f7100](https://github.com/Vatsim-Scandinavia/controlcenter/commit/39f7100bcd1199cf890868eda03f57ede2c86037))
* **deps:** update mlocati/php-extension-installer docker tag to v2.2.18 ([#894](https://github.com/Vatsim-Scandinavia/controlcenter/issues/894)) ([3cbbda5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3cbbda52d9db6b4112ef0de24f9ec3577478b903))
* **deps:** update node.js to v21.7.3 ([#897](https://github.com/Vatsim-Scandinavia/controlcenter/issues/897)) ([a4e2bdf](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a4e2bdf6ece4d69573dfd7025fd1a24db4f7c3a5))

## [5.2.5](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.2.4...v5.2.5) (2024-04-09)


### Bug Fixes

* mails not bcc'ing to work email setting ([8e1a876](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8e1a876145e6d4569f7f08e81cded5b5c8297d59))


### Miscellaneous Chores

* **deps:** update dependency @fortawesome/fontawesome-free to v6.5.2 ([#888](https://github.com/Vatsim-Scandinavia/controlcenter/issues/888)) ([0c4787b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0c4787bac78a8662ca8a7491cde93d86074b2a72))
* **deps:** update dependency barryvdh/laravel-debugbar to v3.13.3 ([#890](https://github.com/Vatsim-Scandinavia/controlcenter/issues/890)) ([9f009a5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9f009a521a1d664014bac7dc0e29f21d1d9f61a9))
* **deps:** update dependency bootstrap-table to v1.22.4 ([#882](https://github.com/Vatsim-Scandinavia/controlcenter/issues/882)) ([f73f080](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f73f080e4bb5a6e60765b416961227bc29ebf65d))
* **deps:** update dependency graham-campbell/markdown to v15.2.0 ([#872](https://github.com/Vatsim-Scandinavia/controlcenter/issues/872)) ([aaf7c1c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/aaf7c1c0c22c4550dfeb2503c42ab58d0238d55d))
* **deps:** update dependency laravel/framework to v10.48.5 ([#879](https://github.com/Vatsim-Scandinavia/controlcenter/issues/879)) ([2d6ab6d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2d6ab6d838b0784924b3456a65dddf93c479e117))
* **deps:** update dependency laravel/pint to v1.15.1 ([#891](https://github.com/Vatsim-Scandinavia/controlcenter/issues/891)) ([8025653](https://github.com/Vatsim-Scandinavia/controlcenter/commit/80256535ce3c5cd9dd493cd28aae7b3f75ab997d))
* **deps:** update dependency laravel/ui to v4.5.1 ([#884](https://github.com/Vatsim-Scandinavia/controlcenter/issues/884)) ([6ef13a5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6ef13a5243ce69b050ee491b9d19aeac49d0dc21))
* **deps:** update dependency mockery/mockery to v1.6.11 ([#874](https://github.com/Vatsim-Scandinavia/controlcenter/issues/874)) ([1276b70](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1276b70ac19bbd5a80b46a4e0bf3062054aa2265))
* **deps:** update dependency phpunit/phpunit to v10.5.17 ([#878](https://github.com/Vatsim-Scandinavia/controlcenter/issues/878)) ([e579487](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e5794879eeafc8e4deec02e5c4c1a96b77443c21))
* **deps:** update dependency sass to v1.74.1 ([#892](https://github.com/Vatsim-Scandinavia/controlcenter/issues/892)) ([aa94623](https://github.com/Vatsim-Scandinavia/controlcenter/commit/aa94623701de6a8bb039a1a2fafc355d2e2fd6ba))
* **deps:** update dependency spatie/laravel-ignition to v2.5.1 ([#893](https://github.com/Vatsim-Scandinavia/controlcenter/issues/893)) ([2dc90b7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2dc90b716279ae4231bad538fe1190b8c680259c))
* **deps:** update dependency vite to v5.1.7 [security] ([#886](https://github.com/Vatsim-Scandinavia/controlcenter/issues/886)) ([93b499c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/93b499cfdc909ff68ab349a15060ac6c990647da))
* **deps:** update dependency vite to v5.2.8 ([#875](https://github.com/Vatsim-Scandinavia/controlcenter/issues/875)) ([a0c1d62](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a0c1d6260016f5ab0b6168ddc3d80c259491184b))
* **deps:** update docker.io/library/php docker tag to v8.3.4 ([#870](https://github.com/Vatsim-Scandinavia/controlcenter/issues/870)) ([835bcb6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/835bcb6b1131e054c836bafdcd99594b7ac7a724))
* **deps:** update mlocati/php-extension-installer docker tag to v2.2.7 ([#873](https://github.com/Vatsim-Scandinavia/controlcenter/issues/873)) ([8944307](https://github.com/Vatsim-Scandinavia/controlcenter/commit/89443078573eebe8cd054906bdea084c3ad92632))
* **deps:** update node.js to v21.7.2 ([#889](https://github.com/Vatsim-Scandinavia/controlcenter/issues/889)) ([302d382](https://github.com/Vatsim-Scandinavia/controlcenter/commit/302d38292c48b81e445bb553073755078d6cb4db))

## [5.2.4](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.2.3...v5.2.4) (2024-03-26)


### Bug Fixes

* booking api error messages ([4d25f28](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4d25f284f634fe9c6c45e0dcc30bac2ffd46ed37))
* booking of positions with long callsign ([d04786e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d04786eb548f88c3081efd20b7b43ef6f66f0149))

## [5.2.3](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.2.2...v5.2.3) (2024-03-25)


### Bug Fixes

* being able to submit multiple votes ([e7c8117](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e7c8117cd484ba1429459983689c9aee6e46280e))
* typo in endorsements ([e9954bb](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e9954bb3a67f6cad13988ff7cf5ce585dbca1aa2))

## [5.2.2](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.2.1...v5.2.2) (2024-03-15)


### Bug Fixes

* added missing User-Agent for division api ([6aed00b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6aed00bf8df9db1cf8891d6e5b7b301b104fa3d1)), closes [#866](https://github.com/Vatsim-Scandinavia/controlcenter/issues/866)
* **ci:** move extra-files into config ([4607ed5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4607ed5bbb827cb55ea3b9c9a9045b5a3909faa1))
* **ci:** update app version in release-please ([#857](https://github.com/Vatsim-Scandinavia/controlcenter/issues/857)) ([4a5cfa3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4a5cfa33a5b847a8f7447891c9b012b6f0eaa9b4))
* division exam icons ([0bdf3ce](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0bdf3cef71f74977a526a2c2d1e8277a29c9b38f))
* unnecessary amount of calls by endorsement sync ([752dbb3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/752dbb3cd2ef28d8f0eb5fced370183af891986d))
* vote criteria that only members can vote ([24fd1f8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/24fd1f8caebc187e7147b493b0ab1db007427264)), closes [#867](https://github.com/Vatsim-Scandinavia/controlcenter/issues/867)


### Miscellaneous Chores

* **deps:** update dependency barryvdh/laravel-debugbar to v3.12.2 ([#861](https://github.com/Vatsim-Scandinavia/controlcenter/issues/861)) ([4099f8f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4099f8fd2e1039450fb0bbc801aaf4a30e428b9b))
* **deps:** update dependency laravel/framework to v10.48.3 ([#868](https://github.com/Vatsim-Scandinavia/controlcenter/issues/868)) ([02e0990](https://github.com/Vatsim-Scandinavia/controlcenter/commit/02e09906a51ffcc581f2c115045ecb8abc67fbc4))
* **deps:** update dependency sass to v1.72.0 ([#865](https://github.com/Vatsim-Scandinavia/controlcenter/issues/865)) ([0c69fe2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0c69fe230ed950212b25a95c2752d1ef46c4f5fc))
* **deps:** update mlocati/php-extension-installer docker tag to v2.2.3 ([#869](https://github.com/Vatsim-Scandinavia/controlcenter/issues/869)) ([05cd0f7](https://github.com/Vatsim-Scandinavia/controlcenter/commit/05cd0f773650b1ef1bc0b9637cfbbd237e9ad855))

## [5.2.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.2.0...v5.2.1) (2024-03-12)


### Bug Fixes

* error when applying for training ([575379a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/575379a323ea892300876bde83bd5e52c627e356))
* subdivision short names ([#848](https://github.com/Vatsim-Scandinavia/controlcenter/issues/848)) ([3bfa594](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3bfa594be6830755418cb65d1bf0e39d4393c8af))


### Miscellaneous Chores

* **deps:** update dependency barryvdh/laravel-debugbar to v3.12.1 ([#851](https://github.com/Vatsim-Scandinavia/controlcenter/issues/851)) ([9d328e8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9d328e8411800c4ce077fcd3e7147c514035a9a0))
* **deps:** update dependency laravel/framework to v10.48.2 ([#854](https://github.com/Vatsim-Scandinavia/controlcenter/issues/854)) ([13d27e3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/13d27e398021f64f5cbba22d2854f1abe3a4eb4c))
* **deps:** update dependency mockery/mockery to v1.6.9 ([#852](https://github.com/Vatsim-Scandinavia/controlcenter/issues/852)) ([93cdbb3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/93cdbb3bdbdd391fa5ca649ddd109c503dcc5276))
* **deps:** update dependency phpunit/phpunit to v10.5.13 ([#853](https://github.com/Vatsim-Scandinavia/controlcenter/issues/853)) ([b9657ca](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b9657ca4a3f6e4d8044605f9b6c99aa3eddb9830))

## [5.2.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.1.1...v5.2.0) (2024-03-11)


### Features

* integration with VATSIM API Core v2 (rating times) ([26a30f5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/26a30f5d1155e095e3e898e91d091482d8fed558))
* integration with VATSIM API Core v2 (roster) ([b3ba08a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b3ba08a31537ce2d48def05314dd6d8b624d5480))
* subdivision short names ([686985d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/686985d5820c532e9b3fa18ab00222077880e7be))


### Bug Fixes

* activity logic when applying ([e7f38b0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e7f38b069a2ced933dae5a37feacdcadd63d4f2e))
* missing Content-Type in FileController ([#841](https://github.com/Vatsim-Scandinavia/controlcenter/issues/841)) ([321cb28](https://github.com/Vatsim-Scandinavia/controlcenter/commit/321cb283d004fda82bea1d96ccc71a3941a7c5ed))
* s1 exams no longer uploaded to division ([d519055](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d51905558fe855dfdc5e08a1294c3be41e504dc2))


### Miscellaneous Chores

* **deps:** update dependency barryvdh/laravel-debugbar to v3.11.1 ([#845](https://github.com/Vatsim-Scandinavia/controlcenter/issues/845)) ([c69f961](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c69f961215191dd31817025e8e6e15dc56767b9f))
* **deps:** update dependency phpunit/phpunit to v10.5.12 ([#846](https://github.com/Vatsim-Scandinavia/controlcenter/issues/846)) ([3a9d33d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3a9d33df5ccee973c31ceecd5269f68791ec3237))
* **deps:** update dependency vite to v5.1.6 ([#847](https://github.com/Vatsim-Scandinavia/controlcenter/issues/847)) ([ba5e0d3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ba5e0d3cdf108dbdabb91ae9c19537b30fccbd67))
* **deps:** update node.js to v21.7.1 ([#843](https://github.com/Vatsim-Scandinavia/controlcenter/issues/843)) ([ee75f42](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ee75f42f6796ed33bf0918c7024fccc455fd7c0a))

## [5.1.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.1.0...v5.1.1) (2024-03-05)


### Bug Fixes

* only upload CPT exams to integration ([239b0b9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/239b0b9cde26be688f5203d84090104a8eb40145)), closes [#832](https://github.com/Vatsim-Scandinavia/controlcenter/issues/832)


### Miscellaneous Chores

* **config:** migrate config .github/renovate.json ([0b6b635](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0b6b635d8392708e6ee0f17185ef8a0ad21d0faa))
* **config:** migrate renovate config ([#839](https://github.com/Vatsim-Scandinavia/controlcenter/issues/839)) ([0b6b635](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0b6b635d8392708e6ee0f17185ef8a0ad21d0faa))
* **deps:** update dependency doctrine/dbal to v3.8.3 ([b8df474](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b8df474f9814fde6afde6cce686a98f2fbb3e45f))
* **deps:** update dependency laravel/framework to v10.47.0 ([2ff02ba](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2ff02ba745ff292d8d02b31e9cae54e1f1be06a4))
* **deps:** update dependency laravel/ui to v4.5.0 ([eea1d9d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/eea1d9d4ac118d0fd120289cbcad8d55bb8cc7fa))
* **deps:** update dependency vite to v5.1.5 ([1f2511a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1f2511a099094e5d1064640d95182596f7b4987a))

## [5.1.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.0.4...v5.1.0) (2024-03-03)


### Features

* division API integration to tasks ([#789](https://github.com/Vatsim-Scandinavia/controlcenter/issues/789)) ([a0ab835](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a0ab83562584badb26e27cdcd3e78281311fdf50))
* Mark users who leave subdiv as inactive ([0ddceb0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0ddceb00cd185221c5097010ceef859c7a4b27d1))
* require refresh to include all endorsements ([308d1b4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/308d1b420e09a6b34d989dfd96d33f616c37ab4d))


### Bug Fixes

* error when missing fields in manual training creation ([4f58bd9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4f58bd9b636b1a5f789d6c660d64f8c3a7bc4b9c))
* improved sort of endorsements in user view ([891c81c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/891c81c951042a42fe0302fa1529bed6789c5dba))
* re-opening trainings causing student to have multiple trainings ([89fd02f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/89fd02f291be0dbc8c917ad62518379b21ffe21e))
* rename position to facility endorsements ([67a805d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/67a805d79370dd2ca220d9e4dd349c80d63079c0))
* scoped task assign suggestion based on area ([4c19076](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4c19076fd9cf01a6d2fde06bd43866c7dc98b21e))
* show visiting in roster ([5a3cd6d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5a3cd6d3de11aa3a40460bc7691dd78ecf4cddb9))
* showing double of same endorsement for visitors ([cc9f118](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cc9f1186b1bb0572f4c32777610dfb29b7c82a4d))


### Miscellaneous Chores

* **deps:** update dependency barryvdh/laravel-debugbar to v3.10.6 ([#822](https://github.com/Vatsim-Scandinavia/controlcenter/issues/822)) ([d605e32](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d605e32c0fb8c6a82c46026a9401a35671282de9))

## [5.0.4](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.0.3...v5.0.4) (2024-03-01)


### Bug Fixes

* make users with familiarisation training active ([3f2f1b2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3f2f1b243c5143bf0f5ff6c9c659fd337f5587a7))
* user activity not set on completion if they had no hours in area ([1ffca2d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1ffca2d885ffe6715a843d3a655ab42b4bc9f473))

## [5.0.3](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.0.2...v5.0.3) (2024-02-29)


### Bug Fixes

* added endorsement type ([cf524f5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cf524f5a93fe4c247a80376d67447b2e62e15fc2))
* area_id migration unsync ([12d02f5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/12d02f5d0a1a19b83d36927e4af1a279643cafe9))
* force user to choose training ([063e64b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/063e64b951e2794b734c250be09bb6e5ab2a655f))
* removed autobundle with ratings ([3f94802](https://github.com/Vatsim-Scandinavia/controlcenter/commit/3f94802a6c86cb41b41c4f0626741f4226c2cc8d))
* support for websites as student SOP ([c3a904e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c3a904ee53fed72c5bbce0a2cf1c50c4eebc5087))


### Miscellaneous Chores

* **deps:** update dependency bootstrap to v5.3.3 ([dea9883](https://github.com/Vatsim-Scandinavia/controlcenter/commit/dea9883f7669f9f1d232a0d9a67d552eb50ecede))
* **deps:** update dependency bootstrap-table to v1.22.3 ([7116357](https://github.com/Vatsim-Scandinavia/controlcenter/commit/71163578f18be31488067f833ca0d4e0edef44a6))
* **deps:** update dependency chart.js to v4.4.2 ([8277249](https://github.com/Vatsim-Scandinavia/controlcenter/commit/827724947ef5777e4092f396b511994b512ade6b))
* **deps:** update dependency laravel-vite-plugin to v1.0.2 ([aedaf76](https://github.com/Vatsim-Scandinavia/controlcenter/commit/aedaf766e9a9de57c63cf145ea4f0356aa7ee9f3))
* **deps:** update dependency laravel/framework to v10.46.0 ([d469fa1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d469fa1ad22dd51b764e3c213b030f564df885f6))
* **deps:** update dependency laravel/pint to v1.14.0 ([#812](https://github.com/Vatsim-Scandinavia/controlcenter/issues/812)) ([e9299a1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e9299a1dfc49ef5a4a07865e18cb00ba561c3209))
* **deps:** update dependency phpunit/phpunit to v10.5.11 ([#814](https://github.com/Vatsim-Scandinavia/controlcenter/issues/814)) ([99a09d4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/99a09d46b4cc82cdee23e86ff242d4fade9ccd28))
* **deps:** update dependency sass to v1.71.1 ([ff1fd4c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ff1fd4cacdcf3d4ab2c62759ee43309dca0f9b55))
* **deps:** update dependency vite to v5.1.4 ([6c9a5bf](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6c9a5bf9e48cf99019125158aa2ec40ec263b9fc))
* **deps:** update dependency vue to v3.4.21 ([de4ff64](https://github.com/Vatsim-Scandinavia/controlcenter/commit/de4ff640ed0698f49c0f04b1aaec5de022c17ff2))
* **deps:** update docker.io/library/php docker tag to v8.3.3 ([#809](https://github.com/Vatsim-Scandinavia/controlcenter/issues/809)) ([8777b5c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8777b5c940b72dc93efc7923f4c79f2156c07f68))
* **deps:** update node.js to v21.6.2 ([#804](https://github.com/Vatsim-Scandinavia/controlcenter/issues/804)) ([5fbae0e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5fbae0eca516d60368082588dc61539e17731382))

## [5.0.2](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.0.1...v5.0.2) (2024-02-16)


### Bug Fixes

* area-&gt;positions relationship ([b3d5a7f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b3d5a7f13e90a4bc9b528dfa83d724400743f5c7))
* rounded atc hours in training list ([19e40d5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/19e40d5936e930a90218bbabcbceaabef35d4902))

## [5.0.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v5.0.0...v5.0.1) (2024-02-15)


### Bug Fixes

* ATC hours in training index was zero ([1b82ba9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1b82ba99722da5d77f7d700f6e144c499c457970)), closes [#792](https://github.com/Vatsim-Scandinavia/controlcenter/issues/792)
* check online controllers missing null check ([c151f0a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c151f0aee0bf4b18549ce6fca22409abee28be1d)), closes [#793](https://github.com/Vatsim-Scandinavia/controlcenter/issues/793)
* move activity and notification to area level fixes [#795](https://github.com/Vatsim-Scandinavia/controlcenter/issues/795) ([a05f7c3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a05f7c3bfeebca61a4e77ed6c4d6ba9ae7022c70))
* roster dropdown rating filter ([460ddd5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/460ddd583e6a6549ea4d39b0005dedd898e6a7c2))
* work email displaying wrong in settings ([11b8e51](https://github.com/Vatsim-Scandinavia/controlcenter/commit/11b8e51d454578cdbfeebad27bcb8f4ce8cf9cd9)), closes [#791](https://github.com/Vatsim-Scandinavia/controlcenter/issues/791)


### Miscellaneous Chores

* **deps:** update dependency barryvdh/laravel-debugbar to v3.10.1 ([#794](https://github.com/Vatsim-Scandinavia/controlcenter/issues/794)) ([9b607d4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9b607d45098104abe876b2b8d4831247dcfd6eb4))
* **deps:** update dependency barryvdh/laravel-debugbar to v3.10.5 ([#796](https://github.com/Vatsim-Scandinavia/controlcenter/issues/796)) ([4e1d154](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4e1d154219d23bb1e0e108fe9b19a893dc67e2d3))
* **deps:** update dependency doctrine/dbal to v3.8.2 ([#803](https://github.com/Vatsim-Scandinavia/controlcenter/issues/803)) ([03aa548](https://github.com/Vatsim-Scandinavia/controlcenter/commit/03aa54810e7dc060467bd1562a9f9f5897a09615))
* **deps:** update dependency laravel/framework to v10.44.0 ([#798](https://github.com/Vatsim-Scandinavia/controlcenter/issues/798)) ([356501c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/356501cfb8a8a3aa51a64a27634c58cf3552cbdc))
* **deps:** update dependency laravel/pint to v1.13.11 ([#799](https://github.com/Vatsim-Scandinavia/controlcenter/issues/799)) ([c2f4b6b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c2f4b6bedbaeba63ebad03107b4bf264bae9fff1))
* **deps:** update dependency vite to v5.1.3 ([#801](https://github.com/Vatsim-Scandinavia/controlcenter/issues/801)) ([cd17348](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cd17348163c23e8511a7600aca4bb193a158ab76))
* **deps:** update dependency vue to v3.4.19 ([#797](https://github.com/Vatsim-Scandinavia/controlcenter/issues/797)) ([f4c9239](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f4c9239da4363c5ae6d81a04f1ac7ae9ea4bb139))

## [5.0.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v4.5.0...v5.0.0) (2024-02-11)


### ⚠ BREAKING CHANGES

* GCAP Support (rosters and removal of S1 functions) ([#764](https://github.com/Vatsim-Scandinavia/controlcenter/issues/764))

### Features

* activity graph on user profile ([af40e1b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/af40e1b1abc4993a64ae516a992fbfdb3b7381ac)), closes [#507](https://github.com/Vatsim-Scandinavia/controlcenter/issues/507)
* feedback url in completed emails ([15cb267](https://github.com/Vatsim-Scandinavia/controlcenter/commit/15cb267a87e430dd3d09c50045f3559bff39aa77)), closes [#759](https://github.com/Vatsim-Scandinavia/controlcenter/issues/759)
* GCAP Support (rosters and removal of S1 functions) ([#764](https://github.com/Vatsim-Scandinavia/controlcenter/issues/764)) ([a1b73d5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a1b73d5873d97a8a073cc54cb64dce1f6bfcd13c)), closes [#753](https://github.com/Vatsim-Scandinavia/controlcenter/issues/753)
* related tasks in training view ([7db334c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7db334c9f86614200b0f65959ca8d26639163412)), closes [#762](https://github.com/Vatsim-Scandinavia/controlcenter/issues/762)


### Bug Fixes

* **ci:** extract global settings from packages ([d9bfbd2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d9bfbd2c93ff2304fdbe4f8838885007463c7695))
* **ci:** remove draft & redundant release-type ([84c0181](https://github.com/Vatsim-Scandinavia/controlcenter/commit/84c01811dc84210c66aa9c7c62cf6243ab1cafc0))
* editable training comments by other than author ([92404ef](https://github.com/Vatsim-Scandinavia/controlcenter/commit/92404ef0d0c55f4b8ed81f183cbd83f7f48be1ed)), closes [#752](https://github.com/Vatsim-Scandinavia/controlcenter/issues/752)


### Miscellaneous Chores

* **deps:** manual composer upgrades ([71c0473](https://github.com/Vatsim-Scandinavia/controlcenter/commit/71c0473c3b22534ea7ad66de555d450e45459817))
* **deps:** manual update of composer/npm ([86300c2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/86300c217d2eecdaea4cddbd231f17733123f5fe))
* **deps:** update actions/cache action to v4 ([#777](https://github.com/Vatsim-Scandinavia/controlcenter/issues/777)) ([ba8cfb5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ba8cfb513661caee3965e5e666953e9e37f794ac))
* **deps:** update dependency @vitejs/plugin-vue to v5.0.3 ([fca082d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fca082d15e832b54332ec5f2f5e18ade09882397))
* **deps:** update dependency @vitejs/plugin-vue to v5.0.4 ([b7a4b6b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b7a4b6b0bc467f830dc29c385a714a5ce51dda66))
* **deps:** update dependency bootstrap-table to v1.22.2 ([a3bd11a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a3bd11a752312b3e4d1775d199ade0fddd43d50f))
* **deps:** update dependency doctrine/dbal to v3.8.1 ([9194830](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9194830dda8a626265e6f8283ccf90415b407a5c))
* **deps:** update dependency fakerphp/faker to v1.23.1 ([#746](https://github.com/Vatsim-Scandinavia/controlcenter/issues/746)) ([79ce97e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/79ce97e24f2ac4d953dd730a5520683833c8330e))
* **deps:** update dependency hisorange/browser-detect to v5.0.2 ([5dff455](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5dff455fea568c35faeb02bd055718f146c1c535))
* **deps:** update dependency hisorange/browser-detect to v5.0.3 ([36f841e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/36f841e0947db5faf5069673719209fb2d60bcc1))
* **deps:** update dependency laravel-vite-plugin to v1.0.1 ([adb7b24](https://github.com/Vatsim-Scandinavia/controlcenter/commit/adb7b24303daf3dec43bb4b76754860a77813994))
* **deps:** update dependency laravel/ui to v4.4.0 ([2218e5c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2218e5c5d1e1efe6f1c2e04ff18b538d1755b3b3))
* **deps:** update dependency league/commonmark to v2.4.2 ([b53a4cd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b53a4cdc6882f6fa52a6ae335556d69700c39676))
* **deps:** update dependency moment to v2.30.1 ([b51312f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b51312f5ebad1b2688495ca3b24e1942354674ba))
* **deps:** update dependency phpunit/phpunit to v10.5.10 ([#740](https://github.com/Vatsim-Scandinavia/controlcenter/issues/740)) ([beacd12](https://github.com/Vatsim-Scandinavia/controlcenter/commit/beacd12a79a7004d0d60ee1604e6291607821402))
* **deps:** update dependency sass to v1.70.0 ([6f4c2c2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6f4c2c2e4fb71b066bdda38910cec1e08c3d4d36))
* **deps:** update dependency spatie/laravel-ignition to v2.4.2 ([634b6f6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/634b6f6e651742c7ee82a95d5a5b3f38708de60b))
* **deps:** update dependency vite to v5.0.12 [security] ([f94e764](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f94e764d536a3fd604d75b82ed26642178f209d7))
* **deps:** update dependency vite to v5.1.1 ([#786](https://github.com/Vatsim-Scandinavia/controlcenter/issues/786)) ([914a595](https://github.com/Vatsim-Scandinavia/controlcenter/commit/914a595f37b50eec967153c6839115485ece3c8a))
* **deps:** update dependency vue to v3.4.1 ([456bcc6](https://github.com/Vatsim-Scandinavia/controlcenter/commit/456bcc6495a14602a3e3112dabc536d5e239a82b))
* **deps:** update dependency vue to v3.4.18 ([3998510](https://github.com/Vatsim-Scandinavia/controlcenter/commit/39985106a419fc8d1cbc582e405b8a48f8049ae2))
* **deps:** update docker.io/library/mysql docker tag to v8.3.0 ([#770](https://github.com/Vatsim-Scandinavia/controlcenter/issues/770)) ([4e072aa](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4e072aac4990d1242365b4f0dfe53d0aa6f70553))
* **deps:** update docker.io/library/php docker tag to v8.3.2 ([#742](https://github.com/Vatsim-Scandinavia/controlcenter/issues/742)) ([4c270c2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4c270c2164ceb428eec9839958d72b6e6901bc86))
* **deps:** update google-github-actions/release-please-action action to v4 ([#731](https://github.com/Vatsim-Scandinavia/controlcenter/issues/731)) ([084130c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/084130ce705014e0f5b825b5e39aa1e729ad3257))
* **deps:** update mlocati/php-extension-installer docker tag to v2.1.82 ([#766](https://github.com/Vatsim-Scandinavia/controlcenter/issues/766)) ([969312b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/969312b21eb97a7a45a5b2af2a197fab2ef90b11))
* **deps:** update mlocati/php-extension-installer docker tag to v2.2.0 ([#782](https://github.com/Vatsim-Scandinavia/controlcenter/issues/782)) ([f1cfecd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f1cfecd6b2c7ccd1091313b02ed1571a55ae0fc7))
* **deps:** update mlocati/php-extension-installer docker tag to v2.2.1 ([#783](https://github.com/Vatsim-Scandinavia/controlcenter/issues/783)) ([ba39cee](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ba39ceefaea961fa570e53eeda79cd791e4cf8da))
* **deps:** update mlocati/php-extension-installer docker tag to v2.2.2 ([#787](https://github.com/Vatsim-Scandinavia/controlcenter/issues/787)) ([c46fdc1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c46fdc1ce2024790e86ccfc74dde4ad8e8edc046))
* **deps:** update node.js to v21.6.1 ([#771](https://github.com/Vatsim-Scandinavia/controlcenter/issues/771)) ([55de624](https://github.com/Vatsim-Scandinavia/controlcenter/commit/55de6247aa2417b0053b7b53cdf7564a14f519c5))
* **deps:** update pdm-project/setup-pdm action to v4 ([#779](https://github.com/Vatsim-Scandinavia/controlcenter/issues/779)) ([5d4b7fa](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5d4b7faf14e8df1defa37d5841fa434d4eff746e))
* **deps:** update pre-commit/action action to v3.0.1 ([#784](https://github.com/Vatsim-Scandinavia/controlcenter/issues/784)) ([b664df4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b664df4915501492ee4945a4124d666e8ca1a8f2))

## [4.5.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v4.4.2...v4.5.0) (2024-01-06)


### Features

* added cleanup of permanent endorsements ([6bda09c](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6bda09c197d0dc401367f649da99d5782992b8a0))
* quick add for tasks ([4a3e10b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4a3e10b74d0b31249e10d77b8dbf8cb1ff6ae671))


### Bug Fixes

* added moderators to exam task assignment autocomplete ([9f624d5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9f624d525c976fb89543b5ac28a033a05675d938)), closes [#713](https://github.com/Vatsim-Scandinavia/controlcenter/issues/713)
* autodump warning due to lowercasing ([0e1ebd1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0e1ebd180fb8a3ce1e6bf925827934fa0ddfd955))
* completed training banner on dashboard ([de5922b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/de5922ba3d94d3f75c0ac91f57da92891fedd1b1)), closes [#719](https://github.com/Vatsim-Scandinavia/controlcenter/issues/719)
* **deps:** update dependency @fortawesome/fontawesome-free to v6.5.1 ([#716](https://github.com/Vatsim-Scandinavia/controlcenter/issues/716)) ([fb3451e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fb3451e769623cd38332d73714d4a55b9463343c))
* **deps:** update dependency @vitejs/plugin-vue to v4.5.2 ([#714](https://github.com/Vatsim-Scandinavia/controlcenter/issues/714)) ([59fc250](https://github.com/Vatsim-Scandinavia/controlcenter/commit/59fc2504c2c5948c817003317d78339bb762ad7c))
* **deps:** update dependency @vitejs/plugin-vue to v4.6.0 ([#735](https://github.com/Vatsim-Scandinavia/controlcenter/issues/735)) ([c1bab9f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c1bab9f30de273947a4cf89f730b8143dc32f936))
* **deps:** update dependency chart.js to v4.4.1 ([#724](https://github.com/Vatsim-Scandinavia/controlcenter/issues/724)) ([8d9e32d](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8d9e32d06c06d5ac6e23b97ba4c8dd029b060923))
* **deps:** update dependency graham-campbell/markdown to v15.1.0 ([#729](https://github.com/Vatsim-Scandinavia/controlcenter/issues/729)) ([6ed40a8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6ed40a8c7d4c502cdb257755f3990a617cb6d535))
* **deps:** update dependency guzzlehttp/guzzle to v7.8.1 ([#725](https://github.com/Vatsim-Scandinavia/controlcenter/issues/725)) ([9dadc27](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9dadc278f77bf1c0ca31d5b94608d261c7935617))
* **deps:** update dependency hisorange/browser-detect to v5.0.1 ([#726](https://github.com/Vatsim-Scandinavia/controlcenter/issues/726)) ([bfb0210](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bfb021019d0f6a80b572a514d8f004d6d19b519a))
* **deps:** update dependency laravel/ui to v4.3.0 ([#712](https://github.com/Vatsim-Scandinavia/controlcenter/issues/712)) ([ffd61f1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ffd61f1be7854eec4b2df815fa7774eda8d1cac9))
* **deps:** update dependency vite to v4.5.1 [security] ([#717](https://github.com/Vatsim-Scandinavia/controlcenter/issues/717)) ([467f413](https://github.com/Vatsim-Scandinavia/controlcenter/commit/467f4131c21f2612e7e064c2901bce790cae849b))
* **deps:** update dependency vue to v3.3.13 ([#710](https://github.com/Vatsim-Scandinavia/controlcenter/issues/710)) ([8a2dbc3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8a2dbc3d4359438da727d1f4d3fbf57570184504))
* dont notify already completed/declined tasks ([4e8dec9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4e8dec9e217cd1cb30a7131915f55feb389ba355)), closes [#737](https://github.com/Vatsim-Scandinavia/controlcenter/issues/737)
* pinting new nullable types ([33820c4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/33820c445c48b253a674d12a227e2e1d68986e8a))
* RouteServiceProvider issues ([ac2d665](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ac2d665ab02ffea60fb22bebff43d6286a9a3fd3)), closes [#689](https://github.com/Vatsim-Scandinavia/controlcenter/issues/689)
* task datalist autocomplete bug introduced in 4a3e10b ([b84e22e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b84e22e0dfd4c3eef3c5178b94d9c695c7102f7d))
* tasks required checkbox config ([dd36a61](https://github.com/Vatsim-Scandinavia/controlcenter/commit/dd36a610e1f223422d1cf8d4329c8251a06507cb)), closes [#749](https://github.com/Vatsim-Scandinavia/controlcenter/issues/749)


### Miscellaneous Chores

* **deps:** misc dependency updates ([92e74ee](https://github.com/Vatsim-Scandinavia/controlcenter/commit/92e74ee599258f964040a270ae760568d5ea32cf))
* **deps:** update dependency mockery/mockery to v1.6.7 ([#723](https://github.com/Vatsim-Scandinavia/controlcenter/issues/723)) ([4d5402b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4d5402bfb702e32185d22b7acf26ffb1b3453ffd))
* **deps:** update dependency phpunit/phpunit to v10.5.3 ([#715](https://github.com/Vatsim-Scandinavia/controlcenter/issues/715)) ([7ec7162](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7ec71624581ea6e67defb05bfa75579f0a384b1c))
* **deps:** update Laravel to v10.38.2 ([0febf14](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0febf14e0d81947843eaa9fced015c85697e3750))
* **deps:** update mlocati/php-extension-installer docker tag to v2.1.75 ([#708](https://github.com/Vatsim-Scandinavia/controlcenter/issues/708)) ([5fb85c9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5fb85c97638001443b47e1aaa366baadb82b34c3))
* **deps:** update node.js to v21.5.0 ([#728](https://github.com/Vatsim-Scandinavia/controlcenter/issues/728)) ([dc102ec](https://github.com/Vatsim-Scandinavia/controlcenter/commit/dc102ec23df8c4d286a603e858862f6ab9b747dd))
* **deps:** updated node to 21 in templating ([87ba741](https://github.com/Vatsim-Scandinavia/controlcenter/commit/87ba741cd00eba4bce85c97dba68e12e3ee9216f))
* **deps:** upgraded vite to v5 ([#738](https://github.com/Vatsim-Scandinavia/controlcenter/issues/738)) ([68ba97e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/68ba97e9e860a7d4cf9631f0de6a7fce1ac0b67a))

## [4.4.2](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v4.4.1...v4.4.2) (2023-11-19)


### Bug Fixes

* rating upgrade task comment only for vatsim ratings ([2bcb484](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2bcb484788df37f283720d66efb1e3ea0f5e2cdd))

## [4.4.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v4.4.0...v4.4.1) (2023-11-19)


### Bug Fixes

* incorrect versioning ([91c1ee9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/91c1ee9967a1736b490d100c310573619ff236a6))

## [4.4.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v4.3.3...v4.4.0) (2023-11-19)


### Features

* create upgrade task via exam report ([#704](https://github.com/Vatsim-Scandinavia/controlcenter/issues/704)) ([f8956d1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f8956d1f8815788bf23edebcaf13728d5e9c3125))
* tasks required checkbox config ([204aa37](https://github.com/Vatsim-Scandinavia/controlcenter/commit/204aa37101a652f2bc8aacc65aa7473fac98f952)), closes [#694](https://github.com/Vatsim-Scandinavia/controlcenter/issues/694)


### Bug Fixes

* **deps:** update dependency @vitejs/plugin-vue to v4.5.0 ([#700](https://github.com/Vatsim-Scandinavia/controlcenter/issues/700)) ([90471c5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/90471c5f60771232b54700112083d388ea9d5153))
* **deps:** update dependency doctrine/dbal to v3.7.2 ([#699](https://github.com/Vatsim-Scandinavia/controlcenter/issues/699)) ([708468b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/708468b5891283d463956a501606618ad5dddf8e))
* **deps:** update dependency laravel/framework to v10.32.1 ([#681](https://github.com/Vatsim-Scandinavia/controlcenter/issues/681)) ([6261ddf](https://github.com/Vatsim-Scandinavia/controlcenter/commit/6261ddff6e8ebbeea2498360753062aeb32205bc))
* **deps:** update dependency sass to v1.69.5 ([#683](https://github.com/Vatsim-Scandinavia/controlcenter/issues/683)) ([d16f3b5](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d16f3b59c614443c37b716754b3b902ee293376f))
* **deps:** update dependency sentry/sentry-laravel to v4 ([#701](https://github.com/Vatsim-Scandinavia/controlcenter/issues/701)) ([100d457](https://github.com/Vatsim-Scandinavia/controlcenter/commit/100d457d60c8d342363f66ab3000f1df9f52d1cd))
* **deps:** update dependency vue to v3.3.8 ([#682](https://github.com/Vatsim-Scandinavia/controlcenter/issues/682)) ([86d3f98](https://github.com/Vatsim-Scandinavia/controlcenter/commit/86d3f983228dd12f99bdf52c7721d9d0c750c11c))
* load routeserviceprovider from correct namespace ([0d3ed81](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0d3ed8140f037386841be3ea0b54a28248d8b0c1))
* rounding error in training application hours ([918ec71](https://github.com/Vatsim-Scandinavia/controlcenter/commit/918ec7113fa9ed52313de7d30de7590f9d6f60ad)), closes [#687](https://github.com/Vatsim-Scandinavia/controlcenter/issues/687)
* show task request only in correct training types ([13c7626](https://github.com/Vatsim-Scandinavia/controlcenter/commit/13c76262bce58a499c673687d730fc1751896e7f)), closes [#696](https://github.com/Vatsim-Scandinavia/controlcenter/issues/696)
* submitter link in feedback report ([9bca71e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/9bca71ef5dcf38991256df410520a64f85485dbc)), closes [#697](https://github.com/Vatsim-Scandinavia/controlcenter/issues/697)
* task table responsiveness on small screens ([34e0614](https://github.com/Vatsim-Scandinavia/controlcenter/commit/34e06145ef697f8f1aac816bd5639e1ef04828c3))


### Miscellaneous Chores

* **deps:** update actions/setup-node action to v4 ([#679](https://github.com/Vatsim-Scandinavia/controlcenter/issues/679)) ([0cb7dbe](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0cb7dbe77cd0461ee35cf25d2eb0ac8d4cd5a083))
* **deps:** update dependency phpunit/phpunit to v10.4.2 ([#684](https://github.com/Vatsim-Scandinavia/controlcenter/issues/684)) ([f198920](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f1989205e8e1560b7ce739bbb59a45b0d1487a45))
* **deps:** update docker.io/library/mysql docker tag to v8.2.0 ([#685](https://github.com/Vatsim-Scandinavia/controlcenter/issues/685)) ([5406647](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5406647f01df6d11b82de1a0cb83819a51b5fe62))
* **deps:** update docker.io/library/php docker tag to v8.2.12 ([#686](https://github.com/Vatsim-Scandinavia/controlcenter/issues/686)) ([2d2cdca](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2d2cdca5cb69fd8189d58707fd03c915d4ca1573))
* **deps:** update mlocati/php-extension-installer docker tag to v2.1.65 ([#698](https://github.com/Vatsim-Scandinavia/controlcenter/issues/698)) ([d7d51dd](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d7d51ddceb9a9884a0323c838616a843dd98965a))
* **deps:** update node.js to v20.9.0 ([#671](https://github.com/Vatsim-Scandinavia/controlcenter/issues/671)) ([ffe4c87](https://github.com/Vatsim-Scandinavia/controlcenter/commit/ffe4c87031c545f1b81c3fa88df6696b86ccfb8e))
* **deps:** update node.js to v21 ([#676](https://github.com/Vatsim-Scandinavia/controlcenter/issues/676)) ([01a45e9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/01a45e952c4c6b6a665ac94e03cae87793ba9541))
* **deps:** updated pint to v1.13.6 ([#703](https://github.com/Vatsim-Scandinavia/controlcenter/issues/703)) ([f0bbbf9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/f0bbbf96f832b3cc76fbd3c47c9f6f5f58bbed46))

## [4.3.3](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v4.3.2...v4.3.3) (2023-10-21)


### Bug Fixes

* **deps:** update dependency sass to v1.69.4 ([#672](https://github.com/Vatsim-Scandinavia/controlcenter/issues/672)) ([5f9f35f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/5f9f35fc326365497d7d7e922a317b927d4c6915))
* **deps:** update dependency vite to v4.5.0 ([#673](https://github.com/Vatsim-Scandinavia/controlcenter/issues/673)) ([b777960](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b7779608a47c79b0854fbcc576a0110f2f28146e))
* **deps:** update dependency vue to v3.3.6 ([#677](https://github.com/Vatsim-Scandinavia/controlcenter/issues/677)) ([498f3e3](https://github.com/Vatsim-Scandinavia/controlcenter/commit/498f3e34c89a9c0505ca70d23ab76da004ec9ed9))
* sort sent/archived tasks with closed first ([1f392da](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1f392da2001a339338f8be5ae90ddf31260874df)), closes [#675](https://github.com/Vatsim-Scandinavia/controlcenter/issues/675)
* update atc hours database error ([0ce09f4](https://github.com/Vatsim-Scandinavia/controlcenter/commit/0ce09f45a1e2681f62d6a11dd96afab20f24569f)), closes [#674](https://github.com/Vatsim-Scandinavia/controlcenter/issues/674)

## [4.3.2](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v4.3.1...v4.3.2) (2023-10-14)


### Bug Fixes

* check controller sending email to all ([fec85e2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fec85e2096536b1c4e2a6f300da7416bdd6281c9))

## [4.3.1](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v4.3.0...v4.3.1) (2023-10-14)


### Bug Fixes

* added missing training activity comment ([e52b184](https://github.com/Vatsim-Scandinavia/controlcenter/commit/e52b184a20c2004aa94880be397d3438fd04d2b2))
* added optional label on feedback form ([75b8d52](https://github.com/Vatsim-Scandinavia/controlcenter/commit/75b8d5274328ad0102d3511ed180ab518fe53aea))
* check online controllers errors ([fbb735e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/fbb735ebc8c675449218350e19bbc336f9e59e16))
* typo in endorsement emails ([4742a88](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4742a8857eb858ead24824b7005f5801a6d3064e))

## [4.3.0](https://github.com/Vatsim-Scandinavia/controlcenter/compare/v4.2.3...v4.3.0) (2023-10-13)


### Features

* add feedback form ([#511](https://github.com/Vatsim-Scandinavia/controlcenter/issues/511)) ([8a56c3b](https://github.com/Vatsim-Scandinavia/controlcenter/commit/8a56c3b93fca1bafaa2f8ffdf09c4036ceffa947))
* add training request tasks ([#375](https://github.com/Vatsim-Scandinavia/controlcenter/issues/375)) ([24daf8e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/24daf8eaa5d26c7cc46b190ca45c7de531b2fc1a))


### Bug Fixes

* **deps:** update dependency hisorange/browser-detect to v5 ([#662](https://github.com/Vatsim-Scandinavia/controlcenter/issues/662)) ([413fe30](https://github.com/Vatsim-Scandinavia/controlcenter/commit/413fe3017e2040038e21a4c99b95bff250230408))
* **deps:** update dependency laravel-vite-plugin to v0.8.1 ([#645](https://github.com/Vatsim-Scandinavia/controlcenter/issues/645)) ([2ba8a2f](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2ba8a2f54c86956f88da2984ec7362eddeea2a2d))
* **deps:** update dependency laravel/framework to v10.28.0 ([#659](https://github.com/Vatsim-Scandinavia/controlcenter/issues/659)) ([c9b02ec](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c9b02ece260a7e9155f302f91a7d2e3b1423f4f0))
* **deps:** update dependency sass to v1.69.2 ([#650](https://github.com/Vatsim-Scandinavia/controlcenter/issues/650)) ([317c282](https://github.com/Vatsim-Scandinavia/controlcenter/commit/317c28255d53d37de1557f1aea2f7097ba67a8ec))
* **deps:** update dependency sass to v1.69.3 ([#666](https://github.com/Vatsim-Scandinavia/controlcenter/issues/666)) ([b043732](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b043732583335742687d0050f57f385ceb33920b))
* **deps:** update dependency sentry/sentry-laravel to v3.8.2 ([#667](https://github.com/Vatsim-Scandinavia/controlcenter/issues/667)) ([1480a81](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1480a813bcefbf277ec1d05bf1ea85d73c9d00b0))
* **deps:** update dependency vite to v4.4.11 ([#646](https://github.com/Vatsim-Scandinavia/controlcenter/issues/646)) ([129d667](https://github.com/Vatsim-Scandinavia/controlcenter/commit/129d667e61e69eeee40d95f5c28213dcdeaf7ed0))
* null catching in uri for controller check cron ([06c5776](https://github.com/Vatsim-Scandinavia/controlcenter/commit/06c57765adaf9a6a412f771c81866cb326f9ff98)), closes [#644](https://github.com/Vatsim-Scandinavia/controlcenter/issues/644)


### Miscellaneous Chores

* composer update ([7a5bc61](https://github.com/Vatsim-Scandinavia/controlcenter/commit/7a5bc618beb9e6fde3af03fb2d9a62da8dd22551))
* **deps:** update actions/checkout action to v4 ([#651](https://github.com/Vatsim-Scandinavia/controlcenter/issues/651)) ([64fbaec](https://github.com/Vatsim-Scandinavia/controlcenter/commit/64fbaeca0dfd24af770d2f634ebbc3dbff7d353a))
* **deps:** update dependency laravel/pint to v1.13.3 ([#633](https://github.com/Vatsim-Scandinavia/controlcenter/issues/633)) ([bc43db0](https://github.com/Vatsim-Scandinavia/controlcenter/commit/bc43db0b038fc410293f1613d63f6fdde6a8909f))
* **deps:** update dependency nunomaduro/collision to v7.10.0 ([#665](https://github.com/Vatsim-Scandinavia/controlcenter/issues/665)) ([77cec18](https://github.com/Vatsim-Scandinavia/controlcenter/commit/77cec18e2d628beed2cd5a62417d6534c37eb00a))
* **deps:** update dependency phpunit/phpunit to v10.4.1 ([#647](https://github.com/Vatsim-Scandinavia/controlcenter/issues/647)) ([39b5068](https://github.com/Vatsim-Scandinavia/controlcenter/commit/39b50687883d94e24997d0f331f0152510e2e042))
* **deps:** update docker.io/library/mariadb docker tag to v11 ([#652](https://github.com/Vatsim-Scandinavia/controlcenter/issues/652)) ([b802872](https://github.com/Vatsim-Scandinavia/controlcenter/commit/b8028724f57aeb313c957936685ce1340d65b002))
* **deps:** update docker.io/library/php docker tag to v8.2.11 ([#587](https://github.com/Vatsim-Scandinavia/controlcenter/issues/587)) ([40bb717](https://github.com/Vatsim-Scandinavia/controlcenter/commit/40bb717707e79588b2570ee98d974141c5dedc31))
* **deps:** update docker.io/library/redis docker tag to v7 ([#653](https://github.com/Vatsim-Scandinavia/controlcenter/issues/653)) ([d7ff229](https://github.com/Vatsim-Scandinavia/controlcenter/commit/d7ff229ba6ff73b7ae15690eb6cca2537ef72d6c))
* **deps:** update docker/build-push-action action to v5 ([#654](https://github.com/Vatsim-Scandinavia/controlcenter/issues/654)) ([c6504c2](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c6504c2a52aa1ef9570ba5b162125beae2f26d03))
* **deps:** update docker/login-action action to v3 ([#655](https://github.com/Vatsim-Scandinavia/controlcenter/issues/655)) ([4049dc9](https://github.com/Vatsim-Scandinavia/controlcenter/commit/4049dc92f0c8e2a0bed8dce38bede614da5cfcb1))
* **deps:** update docker/metadata-action action to v5 ([#656](https://github.com/Vatsim-Scandinavia/controlcenter/issues/656)) ([57aba6a](https://github.com/Vatsim-Scandinavia/controlcenter/commit/57aba6a5e6c97a37ceedc116cbde971b3663dc99))
* **deps:** update docker/setup-buildx-action action to v3 ([#660](https://github.com/Vatsim-Scandinavia/controlcenter/issues/660)) ([a3933fa](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a3933fadd6ac6f424473b15f591dc5cacc8473a1))
* **deps:** update mlocati/php-extension-installer docker tag to v2.1.55 ([#605](https://github.com/Vatsim-Scandinavia/controlcenter/issues/605)) ([c6afcd8](https://github.com/Vatsim-Scandinavia/controlcenter/commit/c6afcd8e59aad025e1fe9e149175882e959ba11e))
* **deps:** update mlocati/php-extension-installer docker tag to v2.1.58 ([#657](https://github.com/Vatsim-Scandinavia/controlcenter/issues/657)) ([a5b7b60](https://github.com/Vatsim-Scandinavia/controlcenter/commit/a5b7b60a6aea101303f60f79df0a80d0c4ce16b5))
* **deps:** update node.js to v20.8.0 ([#648](https://github.com/Vatsim-Scandinavia/controlcenter/issues/648)) ([2927412](https://github.com/Vatsim-Scandinavia/controlcenter/commit/2927412e4f96ea4014a274a4b6572838f170c9f4))
* npm updates ([cf9cc9e](https://github.com/Vatsim-Scandinavia/controlcenter/commit/cf9cc9e67299c06def8c32f74b5c92d4d1aea5ee))
* upgrade to laravel 10 ([#638](https://github.com/Vatsim-Scandinavia/controlcenter/issues/638)) ([55a14dc](https://github.com/Vatsim-Scandinavia/controlcenter/commit/55a14dc768874e0585b4c0e080d59a2791cf48e3))
* version bump ([1d0a2a1](https://github.com/Vatsim-Scandinavia/controlcenter/commit/1d0a2a180e10d2aec30bfee8ca84cb8eae5423bf))
