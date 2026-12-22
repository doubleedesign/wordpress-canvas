# Double-E Design WordPress Canvas

A [Composer](https://getcomposer.org/)-managed blank-ish WordPress setup for developing and testing my base configuration, plugins, and theme framework; and for starting a new WordPress or ClassicPress project.

Specifically:
- [Comet Components](https://github.com/doubleedesign/comet-components/) (Blocks plugin, Calendar plugin, parent theme for the block editor)
- [Breadcrumbs](https://github.com/doubleedesign/doublee-breadcrumbs)
- [Base plugin](https://github.com/doubleedesign/doublee-base-plugin)
- [ACF Advanced Image Field](https://github.com/doubleedesign/acf-advanced-image-field)
- [TinyMCE plugins and customisation](https://github.com/doubleedesign/doublee-tinymce)
- [Ninja Forms markup and styling](https://github.com/doubleedesign/doublee-ninja-markup)

Local copies of the above plugins and parent theme are symlinked by the Composer installation process if you use `composer.dev.json`, enabling straightforward Git-integrated development (I have found this setup easier to work with than Git submodules). Other plugins I commonly use (e.g. the free/base versions of [Ninja Forms](https://wordpress.org/plugins/ninja-forms/), [Simply Disable Comments](https://wordpress.org/plugins/simply-disable-comments/), and [The SEO Framework](https://github.com/sybrew/the-seo-framework)) are also installed when running `composer install` or `composer update`.

---
## Table of Contents
- [Prerequisites](#prerequisites)
- [Automated setup](#automated-setup)
- [Manual setup](#manual-setup)
- [Using this repo as a project template](#using-this-repo-as-a-project-template)
- [Additional Resources](#additional-resources)

---
## Prerequisites
- Local development environment with PHP, Composer, MySQL, and Node (e.g., [Laravel Herd Pro](https://herd.laravel.com/))
- [Laravel Pint](https://laravel.com/docs/12.x/pint) installed globally and configured to run on save in your IDE in the individual projects
- [Sass](https://sass-lang.com/install) installed globally and configured to run on save in your IDE for the individual projects that use it
- [Advanced Custom Fields Pro](https://www.advancedcustomfields.com/pro/) licence
- PowerShell 7 (`pwsh.exe`) installed (alternatively, update composer.json to use `powershell.exe` instead of `pwsh.exe` to use Windows PowerShell)
- The ability to execute PowerShell scripts.

To install Pint globally:
```powershell
composer global require laravel/pint
```

To install Sass globally with [Chocolatey](https://chocolatey.org/):
```powershell
choco install sass
```

To enable running PowerShell scripts, you may need to change the execution policy. You can do this for yourself by opening PowerShell as an administrator and running:
```powershell
Set-ExecutionPolicy -Bypass -Scope CurrentUser
```

## Automated setup

> [!NOTE]
> If setting up this repo to work on WordPress Canvas itself, please follow the manual setup instructions below.
> For use as a template repo, automated setup for new sites has moved to my [PowerPress](https://github.com/doubleedesign/powerpress) project.

> [!IMPORTANT]
> If you are using this repo as a project template, follow the [instructions](#using-this-repo-as-a-project-template) below about that before setting up.

> [!NOTE]
> If you update the data in the test site, you can automatically export the database and commit it to Git when you're done using the automated packup script: `./packup.ps1`.

## Manual setup
1. Clone this repository into the same directory as the above-listed projects
2. Install/update dependencies for your configuration of choice with the purpose-made setup script, which also handles some other setup tasks:
   ```powershell
   ./setup.ps1
   ```

   Otherwise, to run `composer install` or `composer update` with the dev configuration, use:
   ```powershell
   $env:COMPOSER = "composer.dev.json"; composer install --prefer-source --no-dev
   ```
   ```powershell
   $env:COMPOSER = "composer.dev.json"; composer update --prefer-source --no-dev
   ```

   This will temporarily set the `COMPOSER` environment variable to point to the `composer.dev.json` file. The post-install script should reset it back to `composer.json` when it is finished. You do not need to manually run the post-install script; as long as it is set in the `post-install-cmd` and `post-update-cmd` sections of the Composer file(s), it will run automatically.

   If a project does not have a `composer.dev.json` file, close the terminal window and open a new one (to clear the temporary environment variable) before running the basic commands:

    ```powershell
    composer update --prefer-source --no-dev
    composer dump-autoload -o
    ```
4. Create a database matching the config provided in `wp-config.php` (or update the config)
5. Import the latest copy of the database dump located in this project's `sql` folder
6. Install WordPress core and symlink the local plugin and theme projects
    ```powershell
    composer install
    ```
7. Copy ACF Pro into the `app/wp-content/plugins` directory (not included in this repo for licensing reasons)
8. If using Laravel Herd, add and secure the site either through the UI or in your terminal with:
    ```powershell
    cd app
    herd link wordpress-canvas
    herd secure
    ```
9. Access the site admin at [https://wordpress-canvas.test/wp-admin](https://wordpress-canvas.test/wp-admin) (or whatever URL your local environment uses), activate the theme and plugins, and enter your ACF Pro licence key
10. Delete unwanted default themes and plugins.

In the plugin/theme projects you intend to edit:
1. If the project has a `composer.json` file, run `composer install`
2. If the project has a `package.json` file, run `npm install`, `pnpm install`, or `yarn install` as appropriate
3. In your IDE config, set the WordPress installation path (PHP → Frameworks in PhpStorm) to this project's `app` folder
4. Refer to project README files for further setup and development instructions (e.g., asset compiling)
5. If you update the data in the test site, you can manually export the database and commit it to Git when you're done, or use the automated script as described above.

---
## Using this repo as a project template

> [!TIP]
> See my [PowerPress](https://github.com/doubleedesign/powerpress) project for a way to automate this if you're on Windows.

1. Remove the `.git` folder, rename the project directory, and run `git init` to initialise it as a new repository
2. Update the `composer.json` file to reflect your new project details and run `composer update` to regenerate the `composer.lock` file
3. Update the folder name and metadata (in `style.scss`) for the child theme to suit your new project
4. Delete the demo/test content in `wp-content/uploads` folder
5. Ensure Laravel Pint and Sass are set up to run on save for the child theme
6. If your project will contain custom post types, taxonomies, and other data-related functionality, create a project-specific plugin
7. Ensure your custom theme, any custom plugins, and any plugins not managed by Composer are not excluded from version control by updating the `.gitignore` file as necessary
8. Delete the test/demo database dumps from the `sql` folder.
9. Replace this `README.md` file with the contents of `README-project.md` and update it to reflect your new project details and setup instructions.

> [!WARNING]
> Do not deploy the `doublee-local-dev` plugin to staging or production sites. It is intended only for local development and may break things and/or pose security risks on live sites.

> [!TIP]
> When you're done with the initial site development, you might want to update `composer.json` to reference the current versions of the plugins and themes you're using instead of the dev versions, to help with intentional update testing and rollout.

---
## Additional Resources
- [Comet Components docs](https://cometcomponents.io)
- [My WordPress plugin template](https://github.com/doubleedesign/wp-plugin-template)
- [WP Packagist](https://wpackagist.org/) - use to install WP.org-listed plugins via Composer

---
## Troubleshooting

See [TROUBLESHOOTING.md](./TROUBLESHOOTING.md) for solutions to common issues.
