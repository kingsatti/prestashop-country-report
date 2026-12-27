<?php
/**
 * Country Report: sales by country on the PrestaShop dashboard.
 *
 * @author    Qaisar Satti
 * @license   https://opensource.org/licenses/MIT MIT License
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class QsCountryReport extends Module
{
    public function __construct()
    {
        $this->name = 'qscountryreport';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'Qaisar Satti';

        parent::__construct();

        $this->displayName = $this->trans('Country Report', [], 'Modules.Qscountryreport.Admin');
        $this->description = $this->trans('See your orders and sales by country on the dashboard.', [], 'Modules.Qscountryreport.Admin');
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => '9.99.99'];
    }

    public function isUsingNewTranslationSystem()
    {
        return true;
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('dashboardZoneTwo')
            && $this->registerHook('dashboardData');
    }

    public function hookDashboardZoneTwo($params)
    {
        $this->context->smarty->assign('date_range', $this->getDateRange($params));

        return $this->display(__FILE__, 'dashboard_zone_two.tpl');
    }

    /**
     * Called by the dashboard on load and every time the dates change.
     */
    public function hookDashboardData($params)
    {
        $body = [];
        foreach ($this->getSalesByCountry($params['date_from'], $params['date_to']) as $row) {
            $country = $row['country'] ?: $this->trans('Unknown country', [], 'Modules.Qscountryreport.Admin');
            $body[] = [
                ['value' => Tools::htmlentitiesUTF8($country), 'class' => 'text-left'],
                ['value' => (int) $row['orders'], 'class' => 'text-center'],
                [
                    'value' => $this->context->getCurrentLocale()->formatPrice((float) $row['sales'], $this->context->currency->iso_code),
                    'class' => 'text-right',
                ],
            ];
        }

        return [
            'data_value' => ['qscountryreport_dates' => Tools::htmlentitiesUTF8($this->getDateRange($params))],
            'data_table' => [
                'qscountryreport_table' => [
                    'header' => [
                        ['title' => $this->trans('Country', [], 'Admin.Global'), 'class' => 'text-left'],
                        ['title' => $this->trans('Orders', [], 'Admin.Global'), 'class' => 'text-center'],
                        ['title' => $this->trans('Sales (tax excl.)', [], 'Modules.Qscountryreport.Admin'), 'class' => 'text-right'],
                    ],
                    'body' => $body,
                ],
            ],
        ];
    }

    /**
     * Same rules as the dashboard's own Sales figure (AdminStatsController::getTotalSales),
     * so the countries add up to it.
     */
    private function getSalesByCountry($dateFrom, $dateTo)
    {
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
            SELECT cl.`name` AS country,
                COUNT(*) AS orders,
                SUM((o.`total_paid_tax_excl` - o.`total_shipping_tax_excl`) / o.`conversion_rate`) AS sales
            FROM `' . _DB_PREFIX_ . 'orders` o
            INNER JOIN `' . _DB_PREFIX_ . 'order_state` os ON os.`id_order_state` = o.`current_state` AND os.`logable` = 1
            LEFT JOIN `' . _DB_PREFIX_ . 'address` a ON a.`id_address` = o.`id_address_delivery`
            LEFT JOIN `' . _DB_PREFIX_ . 'country_lang` cl ON cl.`id_country` = a.`id_country` AND cl.`id_lang` = ' . (int) $this->context->language->id . '
            WHERE o.`invoice_date` BETWEEN "' . pSQL($dateFrom) . ' 00:00:00" AND "' . pSQL($dateTo) . ' 23:59:59"
            ' . Shop::addSqlRestriction(false, 'o') . '
            GROUP BY a.`id_country`, cl.`name`
            ORDER BY sales DESC, country ASC
        ') ?: [];
    }

    private function getDateRange($params)
    {
        return $this->trans(
            'From %from% to %to%',
            ['%from%' => Tools::displayDate($params['date_from']), '%to%' => Tools::displayDate($params['date_to'])],
            'Modules.Qscountryreport.Admin'
        );
    }
}
