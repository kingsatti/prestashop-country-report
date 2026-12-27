# PrestaShop Country Report

Free PrestaShop module that shows your orders and sales by country on the back office dashboard.

- One table: country, number of orders and sales, with the best country first
- Uses the dates you select on the dashboard
- Orders in other currencies are converted to your default currency
- Works with multistore: you see the orders of the shop you selected
- Only reads orders. It does not change your checkout, prices or database

## Requirements

PrestaShop 8 or 9. Tested on PrestaShop 8.2.9 and 9.2.2.

## Installation

1. Download `qscountryreport-1.0.0.zip`.
2. In the back office, go to **Modules > Module Manager** and click **Upload a module**.
3. Select the zip file.
4. Open the **Dashboard**. The **Sales by Country** box is there.

There are no settings.

## How the sales are counted

The module uses the same rules as the **Sales** figure in PrestaShop's own **Dashboard** box, so the countries add up to it:

- orders with a status like Payment accepted, Processing in progress, Shipped or Delivered, by invoice date
- orders with the status Canceled, Refunded or On backorder are not counted
- without tax and shipping costs
- a partial refund is not subtracted while the order keeps a paid status

The country is the delivery address of the order. Orders without an address are shown as **Unknown country**.

## License

MIT. Made by [Qaisar Satti](https://qaisarsatti.com).
