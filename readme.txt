== Vlna a laska ==

Contributors: Tymofii Yermak
Requires at least: 6.8
Tested up to: 6.8.2
Requires PHP: 8.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

== Changelog ==

= 1.0.0 =
* Initial release

= 1.0.1 =
* Admin panel optimization:
  - Removed the theme information page to reduce server load.
  - Disabled loading of related styles, scripts, and AJAX requests.
  - Eliminated unnecessary code execution in the admin area.
  - Removed unused theme info files and assets.
* Core and code improvements:
  - Grouped and checked required files before loading.
  - Improved RTL stylesheet loading logic.
  - Enhanced code documentation and readability.
  - Updated block pattern and block style registration for PHP 8.4 and WordPress 6.8.2 compatibility.
* Block and style management:
  - Moved repeated and global block styles from patterns to theme.json.
  - Cleaned up inline styles in block patterns and templates.
* Includes optimization:
  - Simplified the theme file loader: now only one core file is loaded,
  - Deprecated and removed old include files.
  - Streamlined the functions.php file for better performance.
  - Optimized the loading sequence of theme files.

== Copyright ==

Vlna a laska WordPress Theme, (C) 2025 Tymofii Yermak
Vlna a laska is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

Vlna a laska is based on Blockskit Shop (https://blockskit.com/blockskit-shop/), (C) BlockskitDev, [GPLv3 or later](http://www.gnu.org/licenses/gpl-3.0.html)