# Ecommerce Website Development Using Magento 2

A customized e-commerce store developed during my internship at **Milople Technologies, Bhavnagar**, using Magento 2.

The project focuses on responsive storefront development, custom extension development, and admin-controlled store management.

## Features

- **Custom Magento 2 Theme:** Responsive storefront with customized layouts, header, footer, navigation, and UI/UX.
- **Maintenance Page Extension (`Milople_MaintenancePage`):** Admin-controlled maintenance mode with IP whitelisting and a custom maintenance page.
- **Product Tabs Extension (`Milople_ProductTabs`):** Create, edit, delete, and manage custom product tabs and reusable templates from the admin panel.

## Technologies Used

- Magento 2.4.6
- PHP 8.1
- MySQL
- HTML, CSS, LESS
- JavaScript, jQuery, AJAX
- XML, PHTML
- Composer

## Installation & Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/Devanshi271/Ecommerce-Website-Magento2.git
   ```

2. Navigate to the project directory:

   ```bash
   cd Ecommerce-Website-Magento2
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Configure the local database and Magento environment in `app/etc/env.php`.

5. Run Magento setup commands:

   ```bash
   php bin/magento setup:upgrade
   php bin/magento setup:di:compile
   php bin/magento setup:static-content:deploy -f
   php bin/magento cache:flush
   ```

6. Configure Apache virtual host and access your local storefront in the browser.

**Note:** A working local installation also requires a compatible PHP environment, database, search engine, Magento configuration, and store data. See the Magento documentation for setup requirements.
