<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $permissions = [
        //     'role-list',
        //     'role-create',
        //     'role-edit',
        //     'role-delete',
        //     'user-list',
        //     'user-create',
        //     'user-edit',
        //     'user-delete',
        //     'blog-list',
        //     'blog-create',
        //     'blog-edit',
        //     'blog-delete'
        // ];

        // foreach ($permissions as $permission) {
        //     Permission::create(['name' => $permission]);
        // }

        $permissions = [

            //Role 
            [
                'group_name' => 'role',
                'permissions' => [
                    'role-list',
                    'role-create',
                    'role-edit',
                    'role-delete',
                ]
            ],

            //user 
            [
                'group_name' => 'user',
                'permissions' => [
                    'user-list',
                    'user-create',
                    'user-edit',
                    'user-delete',
                ]
            ],
            //customers 
            [
                'group_name' => 'customers',
                'permissions' => [
                    'customers-list',
                    'customers-create',
                    'customers-edit',
                    'customers-delete',
                    'customer-points'
                ]
            ],
            //suppliers 
            [
                'group_name' => 'suppliers',
                'permissions' => [
                    'suppliers-list',
                    'suppliers-create',
                    'suppliers-edit',
                    'suppliers-delete'
                ]
            ],
            //delivery 
            [
                'group_name' => 'delivery',
                'permissions' => [
                    'delivery-list',
                    'delivery-create',
                    'delivery-edit',
                    'delivery-delete',
                    'status'
                ]
            ],
            //calendar 
            [
                'group_name' => 'calendar',
                'permissions' => [
                    'calendar-list',
                    'calendar-create',
                    'calendar-edit',
                    'calendar-delete'
                ]
            ],
            //quotations 
            [
                'group_name' => 'quotations',
                'permissions' => [
                    'quotations-list',
                    'quotations-create',
                    'quotations-edit',
                    'quotations-delete'
                ]
            ],
            //transfer 
            [
                'group_name' => 'transfer',
                'permissions' => [
                    'transfer-list',
                    'transfer-create',
                    'transfer-edit',
                    'transfer-delete'
                ]
            ],
            //brands 
            [
                'group_name' => 'brands',
                'permissions' => [
                    'brands-list',
                    'brands-create',
                    'brands-edit',
                    'brands-delete'
                ]
            ],
            //categories 
            [
                'group_name' => 'categories',
                'permissions' => [
                    'categories-list',
                    'categories-create',
                    'categories-edit',
                    'categories-delete'
                ]
            ],

            //warehouses 
            [
                'group_name' => 'warehouses',
                'permissions' => [
                    'warehouses-list',
                    'warehouses-create',
                    'warehouses-edit',
                    'warehouses-delete'
                ]
            ],
            //sitesettings 
            [
                'group_name' => 'sitesettings',
                'permissions' => [
                    'sitesettings-list',
                    'sitesettings-create',
                    'sitesettings-edit',
                    'sitesettings-delete'
                ]
            ],
            //logo 
            [
                'group_name' => 'logo',
                'permissions' => [
                    'logo-list',
                    'logo-create',
                    'logo-edit',
                    'logo-delete'
                ]
            ],
            //promo 
            [
                'group_name' => 'promo',
                'permissions' => [
                    'promo-list',
                    'promo-create',
                    'promo-edit',
                    'promo-delete'
                ]
            ],
            //expense_categories 
            [
                'group_name' => 'expense_categories',
                'permissions' => [
                    'expense_categories-list',
                    'expense_categories-create',
                    'expense_categories-edit',
                    'expense_categories-delete'
                ]
            ],
            //units 
            [
                'group_name' => 'units',
                'permissions' => [
                    'units-list',
                    'units-create',
                    'units-edit',
                    'units-delete'
                ]
            ],
            //currencies 
            [
                'group_name' => 'currencies',
                'permissions' => [
                    'currencies-list',
                    'currencies-create',
                    'currencies-edit',
                    'currencies-delete'
                ]
            ],
            //customer_groups 
            [
                'group_name' => 'customer_groups',
                'permissions' => [
                    'customer_groups-list',
                    'customer_groups-create',
                    'customer_groups-edit',
                    'customer_groups-delete'
                ]
            ],
            //coupon 
            [
                'group_name' => 'coupon',
                'permissions' => [
                    'coupon-list',
                    'coupon-create',
                    'coupon-edit',
                    'coupon-delete'
                ]
            ],
            //divisions 
            [
                'group_name' => 'divisions',
                'permissions' => [
                    'divisions-list',
                    'divisions-create',
                    'divisions-edit',
                    'divisions-delete'
                ]
            ],
            //districts 
            [
                'group_name' => 'districts',
                'permissions' => [
                    'districts-list',
                    'districts-create',
                    'districts-edit',
                    'districts-delete'
                ]
            ],
            //areas 
            [
                'group_name' => 'areas',
                'permissions' => [
                    'areas-list',
                    'areas-create',
                    'areas-edit',
                    'areas-delete'
                ]
            ],
            //sales 
            [
                'group_name' => 'sales',
                'permissions' => [
                    'sales-list',
                    'sales-create',
                    'sales-edit',
                    'sales-delete'
                ]
            ],
            //Customers Payment 
            [
                'group_name' => 'customers-payment',
                'permissions' => [
                    'customers-payment-list',
                    'customers-payment-create',
                    'customers-payment-edit',
                    'customers-payment-delete'
                ]
            ],
            //returns 
            [
                'group_name' => 'returns',
                'permissions' => [
                    'returns-list',
                    'returns-create',
                    'returns-edit',
                    'returns-delete',
                    'return-product'
                ]
            ],
            //sliders 
            [
                'group_name' => 'sliders',
                'permissions' => [
                    'sliders-list',
                    'sliders-create',
                    'sliders-edit',
                    'sliders-delete'
                ]
            ],
            //blogs 
            [
                'group_name' => 'blogs',
                'permissions' => [
                    'blogs-list',
                    'blogs-create',
                    'blogs-edit',
                    'blogs-delete'
                ]
            ],
            //eutube 
            [
                'group_name' => 'eutube',
                'permissions' => [
                    'eutube-list',
                    'eutube-create',
                    'eutube-edit',
                    'eutube-delete'
                ]
            ],
            //social_events 
            [
                'group_name' => 'social_events',
                'permissions' => [
                    'social_events-list',
                    'social_events-create',
                    'social_events-edit',
                    'social_events-delete'
                ]
            ],
            //pos
            [
                'group_name' => 'pos',
                'permissions' => [
                    'pos-list',
                    'pos-create',
                    'pos-edit',
                    'pos-delete'
                ]
            ],
            //notifications 
            [
                'group_name' => 'notifications',
                'permissions' => [
                    'notifications-list',
                    'notifications-create',
                    'notifications-edit',
                    'notifications-delete'
                ]
            ],
            //chart_acounts 
            [
                'group_name' => 'chart_acounts',
                'permissions' => [
                    'chart_acounts-list',
                    'chart_acounts-create',
                    'chart_acounts-edit',
                    'chart_acounts-delete'
                ]
            ],
            //income 
            [
                'group_name' => 'income',
                'permissions' => [
                    'income-list',
                    'income-create',
                    'income-edit',
                    'income-delete'
                ]
            ],
            //expense 
            [
                'group_name' => 'expense',
                'permissions' => [
                    'expense-list',
                    'expense-create',
                    'expense-edit',
                    'expense-delete'
                ]
            ],
            //products 
            [
                'group_name' => 'products',
                'permissions' => [
                    'products-list',
                    'products-create',
                    'products-edit',
                    'products-delete'
                ]
            ],
            //group-products 
            [
                'group_name' => 'group-products',
                'permissions' => [
                    'group-products-list',
                    'group-products-create',
                    'group-products-edit',
                    'group-products-delete'
                ]
            ],
            //combo-products 
            [
                'group_name' => 'combo-products',
                'permissions' => [
                    'combo-products-list',
                    'combo-products-create',
                    'combo-products-edit',
                    'combo-products-delete'
                ]
            ],
            //otp-adjustments
            [
                'group_name' => 'otp-adjustments',
                'permissions' => [
                    'otp-adjustments-list',
                    'otp-adjustments-create',
                    'otp-adjustments-edit',
                    'otp-adjustments-delete'
                ]
            ],
            //stock-notifications 
            [
                'group_name' => 'stock-notifications',
                'permissions' => [
                    'stock-notifications-list',
                    'stock-notifications-create',
                    'stock-notifications-edit',
                    'stock-notifications-delete'
                ]
            ],
            //purchase 
            [
                'group_name' => 'purchase',
                'permissions' => [
                    'purchase-list',
                    'purchase-create',
                    'purchase-edit',
                    'purchase-delete'
                ]
            ],
   //supplier-payment 
            [
                'group_name' => 'supplier-payment',
                'permissions' => [
                    'supplier-payment-list',
                    'supplier-payment-create',
                    'supplier-payment-edit',
                    'supplier-payment-delete'
                ]
            ],

            //purchase-return 
            [
                'group_name' => 'purchase-return',
                'permissions' => [
                    'purchase-return-list',
                    'purchase-return-create',
                    'purchase-return-edit',
                    'purchase-return-delete',
                    'add-purchase-return-by-single-product'
                ]
            ],
            //system_settings 
            [
                'group_name' => 'system_settings',
                'permissions' => [
                    'system_settings-list',
                    'system_settings-create',
                    'system_settings-edit',
                    'system_settings-delete'
                ]
            ],
            //giftcard 
            [
                'group_name' => 'giftcard',
                'permissions' => [
                    'giftcard-list',
                    'giftcard-create',
                    'giftcard-edit',
                    'giftcard-delete'
                ]
            ],
            //quantity_adjustments 
            [
                'group_name' => 'quantity_adjustments',
                'permissions' => [
                    'quantity_adjustments-list',
                    'quantity_adjustments-create',
                    'quantity_adjustments-edit',
                    'quantity_adjustments-delete'
                ]
            ],


        ];

        //old code
        // for ($i = 0; $i < count($permissions); $i++) {
        //     $permissionGroup = $permissions[$i]['group_name'];

        //     for ($p = 0; $p < count($permissions[$i]['permissions']); $p++) {

        //         // Create Permissions
        //         Permission::create(['name' => $permissions[$i]['permissions'][$p], 'group_name' => $permissionGroup]);
        //     }
        // }

        //new code
        foreach ($permissions as $permissionGroup) {
            $groupName = $permissionGroup['group_name'];

            foreach ($permissionGroup['permissions'] as $perm) {
                Permission::firstOrCreate(
                    [
                        'name' => $perm,
                        'guard_name' => 'web',   // important!
                    ],
                    [
                        'group_name' => $groupName,
                    ]
                );
            }
        }
    }
}
