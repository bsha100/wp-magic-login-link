# WP Magic Login Link

WP Magic Login Link is a lightweight WordPress plugin that allows users to log in using a secure, one-click magic link sent to their email address.

Instead of remembering and resetting passwords, users can simply enter their email address and receive a login link. When they click the link, they are automatically authenticated and logged in to the site.

This approach is commonly used in modern applications because it reduces login friction and eliminates password-related support issues.

---

## Features

* Passwordless login using secure email magic links
* Simple shortcode to place the login form anywhere on your site
* Temporary login tokens for security
* Automatic authentication when the link is clicked
* Lightweight and compatible with standard WordPress user accounts

---

## Why Use Magic Login Links?

Password resets are one of the most common issues users encounter when accessing accounts. Magic login links simplify this process by allowing users to authenticate through their email instead.

This approach improves user experience by:

* Reducing login friction
* Eliminating forgotten password problems
* Simplifying the authentication process

---

## Installation

1. Download or clone this repository.
2. Upload the plugin folder to:

```
/wp-content/plugins/wp-magic-login-link
```

3. Activate the plugin from the **Plugins** page in the WordPress admin dashboard.

---

## Usage

After activating the plugin, add the login form to any page using the shortcode:

```
[wp_magic_login_form]
```

Visitors can enter their email address and receive a login link.

Once they click the link from their email, they will be automatically logged in.

---

## How It Works

1. A user submits their email address using the login form.
2. The plugin generates a secure temporary login token.
3. A magic login link is emailed to the user.
4. When the user clicks the link, the token is validated.
5. If valid, the user is authenticated and logged in automatically.

Tokens expire after a short period of time for security.

---

## Intended Use

This plugin works well for:

* Membership websites
* Client dashboards
* WooCommerce customer portals
* Community or forum sites
* Any site where password friction creates support requests

---

## Future Improvements

Possible enhancements include:

* Custom email templates
* Token expiration settings
* Login link usage analytics
* Integration with the WordPress login page
* Optional disabling of traditional passwords

---

## License

GPL v2 or later

---

## Contributing

Contributions and suggestions are welcome. If you have ideas for improvements or security enhancements, feel free to open an issue or submit a pull request.
