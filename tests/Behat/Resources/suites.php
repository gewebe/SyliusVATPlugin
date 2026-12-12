<?php

declare(strict_types=1);

use Behat\Config\Config;
use Behat\Config\Filter\TagFilter;
use Behat\Config\Profile;
use Behat\Config\Suite;

return (new Config())
    ->withProfile(
        (new Profile('default'))
            ->withSuite(
                (new Suite('api_address_book_vat_number', ['javascript' => false]))
                    ->withContexts(
                        'sylius.behat.context.hook.doctrine_orm',
                        'sylius.behat.context.hook.guest_cart',
                        'sylius.behat.context.setup.address',
                        'sylius.behat.context.setup.channel',
                        'sylius.behat.context.setup.customer',
                        'sylius.behat.context.setup.geographical',
                        'sylius.behat.context.setup.shop_api_security',
                        'sylius.behat.context.transform.address',
                        'sylius.behat.context.transform.country',
                        'sylius.behat.context.transform.customer',
                        'sylius.behat.context.api.shop.address',
                        'gewebe_sylius_vat_plugin.behat.context.api.shop.address_book_vat',
                    )
                    ->withFilter(new TagFilter('@api_address_book_vat_number && @api')),
            )
            ->withSuite(
                (new Suite('api_checkout_vat_number', ['javascript' => false]))
                    ->withContexts(
                        'sylius.behat.context.hook.doctrine_orm',
                        'sylius.behat.context.hook.guest_cart',
                        'sylius.behat.context.setup.cart',
                        'sylius.behat.context.setup.channel',
                        'sylius.behat.context.setup.customer',
                        'sylius.behat.context.setup.geographical',
                        'sylius.behat.context.setup.product',
                        'sylius.behat.context.setup.shop_api_security',
                        'sylius.behat.context.transform.address',
                        'sylius.behat.context.transform.cart',
                        'sylius.behat.context.transform.country',
                        'sylius.behat.context.transform.customer',
                        'sylius.behat.context.transform.lexical',
                        'sylius.behat.context.transform.product',
                        'sylius.behat.context.transform.shared_storage',
                        'sylius.behat.context.api.shop.cart',
                        'gewebe_sylius_vat_plugin.behat.context.api.shop.checkout_vat',
                    )
                    ->withFilter(new TagFilter('@checkout_vat_number && @api')),
            )
            ->withSuite(
                (new Suite('ui_customer_login_vat_number'))
                    ->withContexts(
                        'sylius.behat.context.hook.doctrine_orm',
                        'sylius.behat.context.setup.address',
                        'sylius.behat.context.setup.channel',
                        'sylius.behat.context.setup.customer',
                        'sylius.behat.context.setup.geographical',
                        'sylius.behat.context.setup.shop_security',
                        'sylius.behat.context.transform.address',
                        'sylius.behat.context.transform.customer',
                        'sylius.behat.context.ui.shop.login',
                        'gewebe_sylius_vat_plugin.behat.context.setup.address',
                        'gewebe_sylius_vat_plugin.behat.context.ui.vat',
                    )
                    ->withFilter(new TagFilter('@customer_login_vat_number && @ui')),
            )
            ->withSuite(
                (new Suite('ui_address_book_vat_number'))
                    ->withContexts(
                        'sylius.behat.context.hook.doctrine_orm',
                        'sylius.behat.context.setup.channel',
                        'sylius.behat.context.setup.geographical',
                        'sylius.behat.context.setup.shop_security',
                        'sylius.behat.context.transform.address',
                        'sylius.behat.context.ui.shop.address_book',
                        'gewebe_sylius_vat_plugin.behat.context.ui.shop.address_book_vat',
                    )
                    ->withFilter(new TagFilter('@address_book_vat_number && @ui')),
            )
            ->withSuite(
                (new Suite('ui_address_book_uk_vat_number'))
                    ->withContexts(
                        'sylius.behat.context.hook.doctrine_orm',
                        'sylius.behat.context.setup.channel',
                        'sylius.behat.context.setup.geographical',
                        'sylius.behat.context.setup.shop_security',
                        'sylius.behat.context.transform.address',
                        'sylius.behat.context.ui.shop.address_book',
                        'gewebe_sylius_vat_plugin.behat.context.ui.shop.address_book_vat',
                    )
                    ->withFilter(new TagFilter('@address_book_uk_vat_number && @ui')),
            )
            ->withSuite(
                (new Suite('ui_channel_vat_number'))
                    ->withContexts(
                        'sylius.behat.context.hook.doctrine_orm',
                        'sylius.behat.context.setup.channel',
                        'sylius.behat.context.setup.geographical',
                        'sylius.behat.context.setup.admin_security',
                        'sylius.behat.context.transform.channel',
                        'sylius.behat.context.transform.country',
                        'sylius.behat.context.ui.admin.managing_channels',
                        'sylius.behat.context.ui.admin.managing_channels_billing_data',
                        'sylius.behat.context.ui.admin.notification',
                        'sylius.behat.context.ui.save',
                        'gewebe_sylius_vat_plugin.behat.context.setup.channel',
                        'gewebe_sylius_vat_plugin.behat.context.ui.admin.managing_channels_vat',
                    )
                    ->withFilter(new TagFilter('@channel_vat_number && @ui')),
            )
            ->withSuite(
                (new Suite('ui_admin_vat_number'))
                    ->withContexts(
                        'sylius.behat.context.hook.doctrine_orm',
                        'sylius.behat.context.setup.admin_security',
                        'sylius.behat.context.setup.channel',
                        'sylius.behat.context.setup.geographical',
                        'sylius.behat.context.setup.order',
                        'sylius.behat.context.setup.payment',
                        'sylius.behat.context.setup.product',
                        'sylius.behat.context.setup.shipping',
                        'sylius.behat.context.setup.zone',
                        'sylius.behat.context.transform.customer',
                        'sylius.behat.context.transform.address',
                        'sylius.behat.context.transform.lexical',
                        'sylius.behat.context.transform.order',
                        'sylius.behat.context.transform.product',
                        'sylius.behat.context.transform.payment',
                        'sylius.behat.context.transform.shipping_method',
                        'sylius.behat.context.transform.shared_storage',
                        'sylius.behat.context.ui.admin.managing_orders',
                        'sylius.behat.context.ui.save',
                        'gewebe_sylius_vat_plugin.behat.context.setup.order',
                        'gewebe_sylius_vat_plugin.behat.context.ui.admin.managing_orders_vat',
                    )
                    ->withFilter(new TagFilter('@admin_vat_number && @ui')),
            )
            ->withSuite(
                (new Suite('ui_checkout_vat_number'))
                    ->withContexts(
                        'sylius.behat.context.hook.doctrine_orm',
                        'sylius.behat.context.setup.cart',
                        'sylius.behat.context.setup.address',
                        'sylius.behat.context.setup.channel',
                        'sylius.behat.context.setup.geographical',
                        'sylius.behat.context.setup.payment',
                        'sylius.behat.context.setup.product',
                        'sylius.behat.context.setup.shop_security',
                        'sylius.behat.context.setup.shipping',
                        'sylius.behat.context.setup.taxation',
                        'sylius.behat.context.setup.zone',
                        'sylius.behat.context.transform.channel',
                        'sylius.behat.context.transform.address',
                        'sylius.behat.context.transform.country',
                        'sylius.behat.context.transform.lexical',
                        'sylius.behat.context.transform.product',
                        'sylius.behat.context.transform.shipping_method',
                        'sylius.behat.context.transform.shared_storage',
                        'sylius.behat.context.transform.tax_category',
                        'sylius.behat.context.transform.user',
                        'sylius.behat.context.transform.zone',
                        'sylius.behat.context.ui.shop.checkout',
                        'sylius.behat.context.ui.shop.checkout.addressing',
                        'sylius.behat.context.ui.shop.checkout.shipping',
                        'sylius.behat.context.ui.shop.checkout.complete',
                        'gewebe_sylius_vat_plugin.behat.context.setup.channel',
                        'gewebe_sylius_vat_plugin.behat.context.setup.address',
                        'gewebe_sylius_vat_plugin.behat.context.ui.shop.checkout.address_vat_number',
                    )
                    ->withFilter(new TagFilter('@checkout_vat_number && @ui')),
            ),
    )
;
