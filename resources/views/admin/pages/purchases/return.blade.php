@extends('admin.layouts.master')
@section('title')
    Purchase Return
@endsection
@section('content')

    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="http://localhost/azanwholesale/">Home</a></li>
                <li><a href="http://localhost/azanwholesale/admin/purchases">Purchases</a></li>
                <li class="active">Return Purchase</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 14/11/2021 18:13 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <script type="text/javascript">
                var count = 1,
                    an = 1,
                    DT = 1,
                    po_edit = 1,
                    product_tax = 0,
                    invoice_tax = 0,
                    total_discount = 0,
                    total = 0,
                    shipping = 0,
                    surcharge = 0,
                    tax_rates = [{
                        "id": "1",
                        "name": "No Tax",
                        "code": "NT",
                        "rate": "0.0000",
                        "type": "2"
                    }, {
                        "id": "2",
                        "name": "VAT @10%",
                        "code": "VAT10",
                        "rate": "10.0000",
                        "type": "1"
                    }, {
                        "id": "3",
                        "name": "GST @6%",
                        "code": "GST",
                        "rate": "6.0000",
                        "type": "1"
                    }, {
                        "id": "4",
                        "name": "VAT @20%",
                        "code": "VT20",
                        "rate": "20.0000",
                        "type": "1"
                    }, {
                        "id": "5",
                        "name": "VAT@2",
                        "code": "VAT2",
                        "rate": "2.0000",
                        "type": "1"
                    }];

                $(document).ready(function() {
                    //localStorage.setItem('redate', '26/09/2021 19:19');
                    localStorage.setItem('reref', '');
                    localStorage.setItem('renote', '');
                    localStorage.setItem('reitems', JSON.stringify({
                        "3971114": {
                            "id": 3971114,
                            "item_id": "742",
                            "label": "Lador Perfect Fill Up Water 13ml (8809500817376)",
                            "row": {
                                "id": "742",
                                "code": "8809500817376",
                                "name": "Lador Perfect Fill Up Water 13ml",
                                "unit": "5",
                                "cost": "90.00",
                                "alert_quantity": "0.0000",
                                "image": "411eac76e7d5a55caa398c23f974d3dd.jpg",
                                "category_id": "168",
                                "subcategory_id": "84",
                                "cf1": "",
                                "cf2": "",
                                "cf3": "",
                                "cf4": "",
                                "cf5": "",
                                "cf6": "",
                                "quantity": "142.0000",
                                "tax_rate": "1",
                                "track_quantity": "1",
                                "warehouse": null,
                                "barcode_symbology": "code128",
                                "tax_method": "1",
                                "type": "standard",
                                "supplier1": "0",
                                "supplier1price": null,
                                "supplier2": null,
                                "supplier2price": null,
                                "supplier3": null,
                                "supplier3price": null,
                                "supplier4": null,
                                "supplier4price": null,
                                "supplier5": null,
                                "supplier5price": null,
                                "promotion": null,
                                "promo_price": null,
                                "start_date": null,
                                "end_date": null,
                                "supplier1_part_no": "",
                                "supplier2_part_no": null,
                                "supplier3_part_no": null,
                                "supplier4_part_no": null,
                                "supplier5_part_no": null,
                                "sale_unit": "5",
                                "purchase_unit": "5",
                                "brand": "64",
                                "slug": "lador-perfect-fill-up-water-13ml",
                                "featured": "1",
                                "weight": "0.0000",
                                "hsn_code": null,
                                "views": "18",
                                "hide": "0",
                                "second_name": "",
                                "hide_pos": "0",
                                "expiry": "",
                                "base_quantity": "50.0000",
                                "base_unit": "5",
                                "base_unit_cost": "97.0000",
                                "qty": "50.0000",
                                "oqty": "50.0000",
                                "purchase_item_id": "41751",
                                "supplier_part_no": null,
                                "received": "50.0000",
                                "quantity_balance": 50,
                                "discount": "0",
                                "option": "",
                                "real_unit_cost": "90.0000"
                            },
                            "units": [{
                                "id": "5",
                                "code": "1",
                                "name": "Pcs",
                                "base_unit": null,
                                "operator": null,
                                "unit_value": null,
                                "operation_value": null
                            }],
                            "tax_rate": {
                                "id": "1",
                                "name": "No Tax",
                                "code": "NT",
                                "rate": "0.0000",
                                "type": "2"
                            },
                            "options": false
                        },
                        "3971115": {
                            "id": 3971115,
                            "item_id": "3886",
                            "label": "lador keratin power glue 1in20\/15g (8809500810575)",
                            "row": {
                                "id": "3886",
                                "code": "8809500810575",
                                "name": "lador keratin power glue 1in20\/15g",
                                "unit": "5",
                                "cost": "100.00",
                                "alert_quantity": "0.0000",
                                "image": "1f3e169a536fa1737f2da82d3a2a266c.jpg",
                                "category_id": "168",
                                "subcategory_id": "84",
                                "cf1": "",
                                "cf2": "",
                                "cf3": "",
                                "cf4": "",
                                "cf5": "",
                                "cf6": "",
                                "quantity": "71.0000",
                                "tax_rate": "1",
                                "track_quantity": "1",
                                "warehouse": null,
                                "barcode_symbology": "code128",
                                "tax_method": "1",
                                "type": "standard",
                                "supplier1": "0",
                                "supplier1price": null,
                                "supplier2": null,
                                "supplier2price": null,
                                "supplier3": null,
                                "supplier3price": null,
                                "supplier4": null,
                                "supplier4price": null,
                                "supplier5": null,
                                "supplier5price": null,
                                "promotion": null,
                                "promo_price": null,
                                "start_date": null,
                                "end_date": null,
                                "supplier1_part_no": "",
                                "supplier2_part_no": null,
                                "supplier3_part_no": null,
                                "supplier4_part_no": null,
                                "supplier5_part_no": null,
                                "sale_unit": "5",
                                "purchase_unit": "5",
                                "brand": "64",
                                "slug": "lador-keratin-power-glue-1in2015g",
                                "featured": "1",
                                "weight": "0.0000",
                                "hsn_code": null,
                                "views": "28",
                                "hide": "0",
                                "second_name": "",
                                "hide_pos": "0",
                                "expiry": "",
                                "base_quantity": "50.0000",
                                "base_unit": "5",
                                "base_unit_cost": "80.0000",
                                "qty": "50.0000",
                                "oqty": "50.0000",
                                "purchase_item_id": "41752",
                                "supplier_part_no": null,
                                "received": "50.0000",
                                "quantity_balance": 50,
                                "discount": "0",
                                "option": "",
                                "real_unit_cost": "100.0000"
                            },
                            "units": [{
                                "id": "5",
                                "code": "1",
                                "name": "Pcs",
                                "base_unit": null,
                                "operator": null,
                                "unit_value": null,
                                "operation_value": null
                            }],
                            "tax_rate": {
                                "id": "1",
                                "name": "No Tax",
                                "code": "NT",
                                "rate": "0.0000",
                                "type": "2"
                            },
                            "options": false
                        },
                        "3971116": {
                            "id": 3971116,
                            "item_id": "713",
                            "label": "Nature Republic Soothing & Moisture Aloe Vera 92% Soothing Gel 300ml (8806173420377)",
                            "row": {
                                "id": "713",
                                "code": "8806173420377",
                                "name": "Nature Republic Soothing & Moisture Aloe Vera 92% Soothing Gel 300ml",
                                "unit": "5",
                                "cost": "400.00",
                                "alert_quantity": "0.0000",
                                "image": "19e0c2c4ddcf90d2f5aed318331d3727.jpg",
                                "category_id": "172",
                                "subcategory_id": "33",
                                "cf1": "",
                                "cf2": "",
                                "cf3": "",
                                "cf4": "",
                                "cf5": "",
                                "cf6": "",
                                "quantity": "1419.0000",
                                "tax_rate": "1",
                                "track_quantity": "1",
                                "warehouse": null,
                                "barcode_symbology": "code128",
                                "tax_method": "1",
                                "type": "standard",
                                "supplier1": "0",
                                "supplier1price": null,
                                "supplier2": null,
                                "supplier2price": null,
                                "supplier3": null,
                                "supplier3price": null,
                                "supplier4": null,
                                "supplier4price": null,
                                "supplier5": null,
                                "supplier5price": null,
                                "promotion": null,
                                "promo_price": null,
                                "start_date": null,
                                "end_date": null,
                                "supplier1_part_no": "",
                                "supplier2_part_no": null,
                                "supplier3_part_no": null,
                                "supplier4_part_no": null,
                                "supplier5_part_no": null,
                                "sale_unit": "5",
                                "purchase_unit": "5",
                                "brand": "42",
                                "slug": "nature-republic-soothing-moisture-aloe-vera-92-soothing",
                                "featured": "1",
                                "weight": "0.0000",
                                "hsn_code": null,
                                "views": "64",
                                "hide": "0",
                                "second_name": "",
                                "hide_pos": "0",
                                "expiry": "",
                                "base_quantity": "600.0000",
                                "base_unit": "5",
                                "base_unit_cost": "380.0000",
                                "qty": "600.0000",
                                "oqty": "600.0000",
                                "purchase_item_id": "41753",
                                "supplier_part_no": null,
                                "received": "600.0000",
                                "quantity_balance": 600,
                                "discount": "0",
                                "option": "",
                                "real_unit_cost": "400.0000"
                            },
                            "units": [{
                                "id": "5",
                                "code": "1",
                                "name": "Pcs",
                                "base_unit": null,
                                "operator": null,
                                "unit_value": null,
                                "operation_value": null
                            }],
                            "tax_rate": {
                                "id": "1",
                                "name": "No Tax",
                                "code": "NT",
                                "rate": "0.0000",
                                "type": "2"
                            },
                            "options": false
                        }
                    }));
                    localStorage.setItem('rediscount', '');
                    localStorage.setItem('retax2', '1');
                    localStorage.setItem('return_surcharge', '0');
                    if (!localStorage.getItem('redate')) {
                        $("#redate").datetimepicker({
                            format: site.dateFormats.js_ldate,
                            fontAwesome: true,
                            language: 'sma',
                            weekStart: 1,
                            todayBtn: 1,
                            autoclose: 1,
                            todayHighlight: 1,
                            startView: 2,
                            forceParse: 0
                        }).datetimepicker('update', new Date());
                    }
                    $(document).on('change', '#redate', function(e) {
                        localStorage.setItem('redate', $(this).val());
                    });
                    if (redate = localStorage.getItem('redate')) {
                        $('#redate').val(redate);
                    }
                    if (reref = localStorage.getItem('reref')) {
                        $('#reref').val(reref);
                    }
                    if (rediscount = localStorage.getItem('rediscount')) {
                        $('#rediscount').val(rediscount);
                    }
                    if (retax2 = localStorage.getItem('retax2')) {
                        $('#retax2').val(retax2);
                    }
                    if (return_surcharge = localStorage.getItem('return_surcharge')) {
                        $('#return_surcharge').val(return_surcharge);
                    }

                    if (localStorage.getItem('reitems')) {
                        loadItems();
                    }
                    /* ------------------------------
                    * Edit Row Quantity
                    ------------------------------- */

                    var old_row_qty;
                    $(document).on("focus", '.rquantity', function() {
                        old_row_qty = $(this).val();
                    }).on("change", '.rquantity', function() {
                        var row = $(this).closest('tr');
                        var new_qty = parseFloat($(this).val()),
                            item_id = row.attr('data-item-id');
                        if (!is_numeric(new_qty) || (new_qty > reitems[item_id].row.oqty)) {
                            $(this).val(old_row_qty);
                            bootbox.alert('Unexpected value provided!');
                            return false;
                        }
                        if (new_qty > reitems[item_id].row.oqty) {
                            bootbox.alert('Unexpected value provided!');
                            $(this).val(old_row_qty);
                            return false;
                        }
                        reitems[item_id].row.base_quantity = new_qty;
                        if (reitems[item_id].row.unit != reitems[item_id].row.base_unit) {
                            $.each(reitems[item_id].units, function() {
                                if (this.id == reitems[item_id].row.unit) {
                                    reitems[item_id].row.base_quantity = unitToBaseQty(new_qty, this);
                                }
                            });
                        }
                        reitems[item_id].row.qty = new_qty;
                        localStorage.setItem('reitems', JSON.stringify(reitems));
                        loadItems();
                    });
                    var old_surcharge;
                    $(document).on("focus", '#return_surcharge', function() {
                        old_surcharge = $(this).val() ? $(this).val() : '0';
                    }).on("change", '#return_surcharge', function() {
                        var new_surcharge = $(this).val() ? $(this).val() : '0';
                        if (!is_valid_discount(new_surcharge)) {
                            $(this).val(new_surcharge);
                            bootbox.alert('Unexpected value provided!');
                            return;
                        }
                        localStorage.setItem('return_surcharge', JSON.stringify(new_surcharge));
                        loadItems();
                    });
                    $(document).on('click', '.redel', function() {
                        var row = $(this).closest('tr');
                        var item_id = row.attr('data-item-id');
                        delete reitems[item_id];
                        row.remove();
                        if (reitems.hasOwnProperty(item_id)) {} else {
                            localStorage.setItem('reitems', JSON.stringify(reitems));
                            loadItems();
                            return;
                        }
                    });
                });
                //localStorage.clear();
                function loadItems() {

                    if (localStorage.getItem('reitems')) {
                        total = 0;
                        count = 1;
                        an = 1;
                        product_tax = 0;
                        invoice_tax = 0;
                        product_discount = 0;
                        order_discount = 0;
                        total_discount = 0;
                        $("#reTable tbody").empty();
                        reitems = JSON.parse(localStorage.getItem('reitems'));

                        $.each(reitems, function() {

                            var item = this;
                            var item_id = site.settings.item_addition == 1 ? item.item_id : item.id;
                            reitems[item_id] = item;

                            var product_id = item.row.id,
                                item_type = item.row.type,
                                combo_items = item.combo_items,
                                item_cost = item.row.cost,
                                item_qty = item.row.qty,
                                item_oqty = item.row.oqty,
                                purchase_item_id = item.row.purchase_item_id,
                                item_bqty = item.row.quantity_balance,
                                item_expiry = item.row.expiry,
                                item_tax_method = item.row.tax_method,
                                item_ds = item.row.discount,
                                item_discount = 0,
                                item_option = item.row.option,
                                item_code = item.row.code,
                                item_name = item.row.name.replace(/"/g, "&#034;").replace(/'/g, "&#039;");
                            var qty_received = (item.row.received >= 0) ? item.row.received : item.row.qty;

                            var item_supplier_part_no = item.row.supplier_part_no ? item.row.supplier_part_no : '';
                            if (item.row.new_entry === 1) {
                                item_bqty = item_qty;
                            }

                            var unit_cost = item.row.real_unit_cost;

                            var product_unit = item.row.unit,
                                base_quantity = item.row.base_quantity;
                            if (product_unit != item.row.base_unit) {
                                $.each(item.units, function() {
                                    if (this.id == product_unit) {
                                        base_quantity = formatDecimal(unitToBaseQty(item.row.qty, this), 4);
                                    }
                                });
                            }

                            var ds = item_ds ? item_ds : '0';
                            if (ds.indexOf("%") !== -1) {
                                var pds = ds.split("%");
                                if (!isNaN(pds[0])) {
                                    item_discount = formatDecimal((parseFloat(((unit_cost) * parseFloat(pds[0])) / 100)),
                                        4);
                                } else {
                                    item_discount = formatDecimal(ds);
                                }
                            } else {
                                item_discount = parseFloat(ds);
                            }
                            product_discount += formatDecimal((item_discount * item_qty), 4);

                            unit_cost = formatDecimal(unit_cost - item_discount);
                            var pr_tax = item.tax_rate;
                            var pr_tax_val = 0,
                                pr_tax_rate = 0;
                            if (site.settings.tax1 == 1) {
                                if (pr_tax !== false) {
                                    if (pr_tax.type == 1) {

                                        if (item_tax_method == '0') {
                                            pr_tax_val = formatDecimal(((unit_cost) * parseFloat(pr_tax.rate)) / (100 +
                                                parseFloat(pr_tax.rate)), 4);
                                            pr_tax_rate = formatDecimal(pr_tax.rate) + '%';
                                        } else {
                                            pr_tax_val = formatDecimal(((unit_cost) * parseFloat(pr_tax.rate)) / 100, 4);
                                            pr_tax_rate = formatDecimal(pr_tax.rate) + '%';
                                        }

                                    } else if (pr_tax.type == 2) {

                                        pr_tax_val = parseFloat(pr_tax.rate);
                                        pr_tax_rate = pr_tax.rate;

                                    }
                                    product_tax += pr_tax_val * item_qty;
                                }
                            }
                            item_cost = item_tax_method == 0 ? formatDecimal((unit_cost - pr_tax_val), 4) : formatDecimal(
                                unit_cost);
                            unit_cost = formatDecimal((unit_cost + item_discount), 4);
                            var sel_opt = '';
                            $.each(item.options, function() {
                                if (this.id == item_option) {
                                    sel_opt = this.name;
                                }
                            });

                            var row_no = item.id;
                            var newTr = $('<tr id="row_' + row_no + '" class="row_' + item_id + '" data-item-id="' +
                                item_id + '"></tr>');
                            tr_html = '<td><input name="purchase_item_id[]" type="hidden" class="rpiid" value="' +
                                purchase_item_id + '"><input name="product_id[]" type="hidden" class="rid" value="' +
                                product_id + '"><input name="product[]" type="hidden" class="rcode" value="' + item_code +
                                '"><input name="product_name[]" type="hidden" class="rname" value="' + item_name +
                                '"><input name="product_option[]" type="hidden" class="roption" value="' + item_option +
                                '"><input name="part_no[]" type="hidden" class="rpart_no" value="' + item_supplier_part_no +
                                '"><span class="sname" id="name_' + row_no + '">' + item_name + ' (' + item_code + ')' + (
                                    sel_opt != '' ? ' (' + sel_opt + ')' : '') + ' <span class="label label-default">' +
                                item_supplier_part_no + '</span></span></td>';
                            if (site.settings.product_expiry == 1) {
                                tr_html +=
                                    '<td><input class="form-control date rexpiry" name="expiry[]" type="text" value="' +
                                    item_expiry + '" data-id="' + row_no + '" data-item="' + item_id + '" id="expiry_' +
                                    row_no + '"></td>';
                            }
                            tr_html +=
                                '<td class="text-right"><input class="form-control input-sm text-right rcost" name="net_cost[]" type="hidden" id="cost_' +
                                row_no + '" value="' + item_cost +
                                '"><input class="rucost" name="unit_cost[]" type="hidden" value="' + unit_cost +
                                '"><input class="realucost" name="real_unit_cost[]" type="hidden" value="' + item.row
                                .real_unit_cost + '"><span class="text-right scost" id="scost_' + row_no + '">' +
                                formatMoney(item_cost) + '</span></td>';
                            tr_html += '<td class="text-center"><span>' + formatDecimal(item_oqty) + '</span></td>';
                            if (po_edit) {
                                tr_html += '<td class="text-center"><span>' + formatDecimal(qty_received) + '</span></td>';
                            }
                            tr_html +=
                                '<td><input class="form-control text-center rquantity" name="quantity[]" type="text" value="' +
                                formatDecimal(item_qty) + '" data-id="' + row_no + '" data-item="' + item_id +
                                '" id="quantity_' + row_no +
                                '" onClick="this.select();"><input name="product_unit[]" type="hidden" class="runit" value="' +
                                product_unit +
                                '"><input name="product_base_quantity[]" type="hidden" class="rbase_quantity" value="' +
                                base_quantity + '"></td>';
                            if (site.settings.product_discount == 1) {
                                tr_html +=
                                    '<td class="text-right"><input class="form-control input-sm rdiscount" name="product_discount[]" type="hidden" id="discount_' +
                                    row_no + '" value="' + item_ds +
                                    '"><span class="text-right sdiscount text-danger" id="sdiscount_' + row_no + '">' +
                                    formatMoney(0 - (item_discount * item_qty)) + '</span></td>';
                            }
                            if (site.settings.tax1 == 1) {
                                tr_html +=
                                    '<td class="text-right"><input class="form-control input-sm text-right rproduct_tax" name="product_tax[]" type="hidden" id="product_tax_' +
                                    row_no + '" value="' + pr_tax.id +
                                    '"><span class="text-right sproduct_tax" id="sproduct_tax_' + row_no + '">' + (
                                        pr_tax_rate ? '(' + pr_tax_rate + ')' : '') + ' ' + formatMoney(pr_tax_val *
                                        item_qty) + '</span></td>';
                            }
                            tr_html += '<td class="text-right"><span class="text-right ssubtotal" id="subtotal_' + row_no +
                                '">' + formatMoney(((parseFloat(item_cost) + parseFloat(pr_tax_val)) * parseFloat(
                                    item_qty))) + '</span></td>';
                            tr_html += '<td class="text-center"><i class="fa fa-times tip redel" id="' + row_no +
                                '" title="Remove" style="cursor:pointer;"></i></td>';
                            newTr.html(tr_html);
                            newTr.prependTo("#reTable");
                            //total += parseFloat(item_cost * item_qty);
                            total += formatDecimal(((parseFloat(item_cost) + parseFloat(pr_tax_val)) * parseFloat(
                                item_qty)));
                            count += parseFloat(item_qty);
                            an++;

                        });

                        // Order level discount calculations
                        if (rediscount = localStorage.getItem('rediscount')) {
                            var ds = rediscount;
                            if (ds.indexOf("%") !== -1) {
                                var pds = ds.split("%");
                                if (!isNaN(pds[0])) {
                                    order_discount = ((total) * parseFloat(pds[0])) / 100;
                                } else {
                                    order_discount = parseFloat(ds);
                                }
                            } else {
                                order_discount = parseFloat(ds);
                            }
                        }

                        // Order level tax calculations
                        if (site.settings.tax2 != 0) {
                            if (retax2 = localStorage.getItem('retax2')) {
                                $.each(tax_rates, function() {
                                    if (this.id == retax2) {
                                        if (this.type == 2) {
                                            invoice_tax = parseFloat(this.rate);
                                        }
                                        if (this.type == 1) {
                                            invoice_tax = parseFloat(((total - order_discount) * this.rate) / 100);
                                        }
                                    }
                                });
                            }
                        }
                        total_discount = parseFloat(order_discount + product_discount);
                        // Totals calculations after item addition
                        var gtotal = parseFloat(((total + invoice_tax) - order_discount));

                        if (return_surcharge = localStorage.getItem('return_surcharge')) {
                            var rs = return_surcharge.replace(/"/g, '');
                            if (rs.indexOf("%") !== -1) {
                                var prs = rs.split('%');
                                var percentage = parseFloat(prs[0]);
                                if (!isNaN(prs[0])) {
                                    surcharge = parseFloat((gtotal * percentage) / 100);
                                } else {
                                    surcharge = parseFloat(rs);
                                }
                            } else {
                                surcharge = parseFloat(rs);
                            }
                        }
                        //console.log(surcharge);
                        gtotal -= surcharge;

                        $('#total').text(formatMoney(total));
                        $('#titems').text((an - 1) + ' (' + (parseFloat(count) - 1) + ')');
                        $('#total_items').val((parseFloat(count) - 1));
                        $('#trs').text(formatMoney(surcharge));
                        if (site.settings.tax1) {
                            $('#ttax1').text(formatMoney(product_tax));
                        }
                        if (site.settings.tax2 != 0) {
                            $('#ttax2').text(formatMoney(invoice_tax));
                        }
                        $('#gtotal').text(formatMoney(gtotal));

                    }
                }
            </script>


            <div class="box">
                <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-minus-circle"></i>Return Purchase</h2>
                </div>
                <div class="box-content">
                    <div class="row">
                        <div class="col-lg-12">

                            <p class="introtext">Please fill in the information below. The field labels marked with
                                * are required input fields.</p>
                            <form action="http://localhost/azanwholesale/admin/purchases/return_purchase/2584"
                                data-toggle="validator" role="form" class="edit-resl-form bv-form"
                                enctype="multipart/form-data" method="post" accept-charset="utf-8" novalidate="novalidate">
                                <button type="submit" class="bv-hidden-submit"
                                    style="display: none; width: 0px; height: 0px;"></button>
                                <input type="hidden" name="token" value="fa9ea494c5ea19c72d9cf1a4d6ce4074">

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="redate">Date *</label> <input type="text" name="date" value=""
                                                    class="form-control input-tip datetime" id="redate" required="required"
                                                    data-original-title="" title="" data-bv-field="date">
                                                <small class="help-block" data-bv-validator="notEmpty"
                                                    data-bv-for="date" data-bv-result="NOT_VALIDATED"
                                                    style="display: none;">Please enter/select a value</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="reref">Reference No</label> <input type="text"
                                                    name="reference_no" value="" class="form-control input-tip" id="reref"
                                                    data-original-title="" title="">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="rediscount">Order Discount *</label> <input type="text"
                                                    name="order_discount" value="0" class="form-control input-tip"
                                                    id="rediscount" required="required" data-original-title="" title=""
                                                    data-bv-field="order_discount">
                                                <small class="help-block" data-bv-validator="notEmpty"
                                                    data-bv-for="order_discount" data-bv-result="NOT_VALIDATED"
                                                    style="display: none;">Please enter/select a value</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="return_surcharge">Return Surcharge *</label> <input type="text"
                                                    name="return_surcharge" value="" class="form-control input-tip"
                                                    id="return_surcharge" required="required" data-original-title=""
                                                    title="" data-bv-field="return_surcharge">
                                                <small class="help-block" data-bv-validator="notEmpty"
                                                    data-bv-for="return_surcharge" data-bv-result="NOT_VALIDATED"
                                                    style="display: none;">Please enter/select a value</small>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="document">Attach Document</label> <span
                                                    class="file-input file-input-new">
                                                    <input id="document" type="file" data-browse-label="Browse ..."
                                                        name="document" data-show-upload="false" data-show-preview="false"
                                                        class="form-control file">
                                                    {{-- <div class="input-group ">
                                                        <div tabindex="-1"
                                                            class="form-control file-caption  kv-fileinput-caption">
                                                            <div class="file-caption-name"></div>
                                                        </div>
                                                        <div class="input-group-btn">
                                                            <button type="button"
                                                                class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"><i
                                                                    class="fa fa-ban-circle"></i> Remove</button>

                                                            <div class="btn btn-primary btn-file"> <i
                                                                    class="fa fa-folder-open"></i> &nbsp;Browse ...
                                                                <input id="document" type="file"
                                                                    data-browse-label="Browse ..." name="document"
                                                                    data-show-upload="false" data-show-preview="false"
                                                                    class="form-control file">
                                                            </div>
                                                        </div>
                                                    </div> --}}
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="control-group table-group">
                                                <label class="table-label">Order Items</label> (Please edit the
                                                return quantity below. You can remove the item or set the return
                                                quantity to zero if it is not being returned)

                                                <div class="controls table-controls">
                                                    <table id="reTable"
                                                        class="table items table-striped table-bordered table-condensed table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th class="col-md-4">Product Name (Product Code)
                                                                </th>
                                                                <th class="col-md-1">Net Unit Cost</th>
                                                                <th class="col-md-1">Quantity</th>
                                                                <th class="col-md-1">Received</th>
                                                                <th class="col-md-1">Returned Quantity</th>
                                                                <th class="col-md-1">Discount</th>
                                                                <th class="col-md-1">Product Tax</th>
                                                                <th>Subtotal (<span class="currency">BDT</span>)
                                                                </th>
                                                                <th style="width: 30px !important; text-align: center;">
                                                                    <i class="fa fa-trash-o"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr id="row_3971116" class="row_3971116"
                                                                data-item-id="3971116">
                                                                <td><input name="purchase_item_id[]" type="hidden"
                                                                        class="rpiid" value="41753"><input
                                                                        name="product_id[]" type="hidden"
                                                                        class="rid" value="713"><input
                                                                        name="product[]" type="hidden"
                                                                        class="rcode" value="8806173420377"><input
                                                                        name="product_name[]" type="hidden"
                                                                        class="rname"
                                                                        value="Nature Republic Soothing &amp; Moisture Aloe Vera 92% Soothing Gel 300ml"><input
                                                                        name="product_option[]" type="hidden"
                                                                        class="roption" value=""><input
                                                                        name="part_no[]" type="hidden"
                                                                        class="rpart_no" value=""><span
                                                                        class="sname" id="name_3971116">Nature
                                                                        Republic Soothing &amp; Moisture Aloe Vera 92%
                                                                        Soothing Gel 300ml (8806173420377) <span
                                                                            class="label label-default"></span></span>
                                                                </td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm text-right rcost"
                                                                        name="net_cost[]" type="hidden" id="cost_3971116"
                                                                        value="400"><input class="rucost"
                                                                        name="unit_cost[]" type="hidden" value="400"><input
                                                                        class="realucost" name="real_unit_cost[]"
                                                                        type="hidden" value="400.0000"><span
                                                                        class="text-right scost"
                                                                        id="scost_3971116">400.00</span></td>
                                                                <td class="text-center"><span>600</span></td>
                                                                <td class="text-center"><span>600</span></td>
                                                                <td><input class="form-control text-center rquantity"
                                                                        name="quantity[]" type="text" value="600"
                                                                        data-id="3971116" data-item="3971116"
                                                                        id="quantity_3971116"
                                                                        onclick="this.select();"><input
                                                                        name="product_unit[]" type="hidden"
                                                                        class="runit" value="5"><input
                                                                        name="product_base_quantity[]" type="hidden"
                                                                        class="rbase_quantity" value="600.0000"></td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm rdiscount"
                                                                        name="product_discount[]" type="hidden"
                                                                        id="discount_3971116" value="0"><span
                                                                        class="text-right sdiscount text-danger"
                                                                        id="sdiscount_3971116">0.00</span></td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm text-right rproduct_tax"
                                                                        name="product_tax[]" type="hidden"
                                                                        id="product_tax_3971116" value="1"><span
                                                                        class="text-right sproduct_tax"
                                                                        id="sproduct_tax_3971116">(0.0000) 0.00</span>
                                                                </td>
                                                                <td class="text-right"><span
                                                                        class="text-right ssubtotal"
                                                                        id="subtotal_3971116">240,000.00</span></td>
                                                                <td class="text-center"><i class="fa fa-times tip redel"
                                                                        id="3971116" title="" style="cursor:pointer;"
                                                                        data-original-title="Remove"></i></td>
                                                            </tr>
                                                            <tr id="row_3971115" class="row_3971115"
                                                                data-item-id="3971115">
                                                                <td><input name="purchase_item_id[]" type="hidden"
                                                                        class="rpiid" value="41752"><input
                                                                        name="product_id[]" type="hidden"
                                                                        class="rid" value="3886"><input
                                                                        name="product[]" type="hidden"
                                                                        class="rcode" value="8809500810575"><input
                                                                        name="product_name[]" type="hidden"
                                                                        class="rname"
                                                                        value="lador keratin power glue 1in20/15g"><input
                                                                        name="product_option[]" type="hidden"
                                                                        class="roption" value=""><input
                                                                        name="part_no[]" type="hidden"
                                                                        class="rpart_no" value=""><span
                                                                        class="sname" id="name_3971115">lador
                                                                        keratin power glue 1in20/15g (8809500810575)
                                                                        <span class="label label-default"></span></span>
                                                                </td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm text-right rcost"
                                                                        name="net_cost[]" type="hidden" id="cost_3971115"
                                                                        value="100"><input class="rucost"
                                                                        name="unit_cost[]" type="hidden" value="100"><input
                                                                        class="realucost" name="real_unit_cost[]"
                                                                        type="hidden" value="100.0000"><span
                                                                        class="text-right scost"
                                                                        id="scost_3971115">100.00</span></td>
                                                                <td class="text-center"><span>50</span></td>
                                                                <td class="text-center"><span>50</span></td>
                                                                <td><input class="form-control text-center rquantity"
                                                                        name="quantity[]" type="text" value="50"
                                                                        data-id="3971115" data-item="3971115"
                                                                        id="quantity_3971115"
                                                                        onclick="this.select();"><input
                                                                        name="product_unit[]" type="hidden"
                                                                        class="runit" value="5"><input
                                                                        name="product_base_quantity[]" type="hidden"
                                                                        class="rbase_quantity" value="50.0000"></td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm rdiscount"
                                                                        name="product_discount[]" type="hidden"
                                                                        id="discount_3971115" value="0"><span
                                                                        class="text-right sdiscount text-danger"
                                                                        id="sdiscount_3971115">0.00</span></td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm text-right rproduct_tax"
                                                                        name="product_tax[]" type="hidden"
                                                                        id="product_tax_3971115" value="1"><span
                                                                        class="text-right sproduct_tax"
                                                                        id="sproduct_tax_3971115">(0.0000) 0.00</span>
                                                                </td>
                                                                <td class="text-right"><span
                                                                        class="text-right ssubtotal"
                                                                        id="subtotal_3971115">5,000.00</span></td>
                                                                <td class="text-center"><i
                                                                        class="fa fa-times tip redel" id="3971115" title=""
                                                                        style="cursor:pointer;"
                                                                        data-original-title="Remove"></i></td>
                                                            </tr>
                                                            <tr id="row_3971114" class="row_3971114"
                                                                data-item-id="3971114">
                                                                <td><input name="purchase_item_id[]" type="hidden"
                                                                        class="rpiid" value="41751"><input
                                                                        name="product_id[]" type="hidden"
                                                                        class="rid" value="742"><input
                                                                        name="product[]" type="hidden"
                                                                        class="rcode" value="8809500817376"><input
                                                                        name="product_name[]" type="hidden"
                                                                        class="rname"
                                                                        value="Lador Perfect Fill Up Water 13ml"><input
                                                                        name="product_option[]" type="hidden"
                                                                        class="roption" value=""><input
                                                                        name="part_no[]" type="hidden"
                                                                        class="rpart_no" value=""><span
                                                                        class="sname" id="name_3971114">Lador
                                                                        Perfect Fill Up Water 13ml (8809500817376) <span
                                                                            class="label label-default"></span></span>
                                                                </td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm text-right rcost"
                                                                        name="net_cost[]" type="hidden" id="cost_3971114"
                                                                        value="90"><input class="rucost"
                                                                        name="unit_cost[]" type="hidden" value="90"><input
                                                                        class="realucost" name="real_unit_cost[]"
                                                                        type="hidden" value="90.0000"><span
                                                                        class="text-right scost"
                                                                        id="scost_3971114">90.00</span></td>
                                                                <td class="text-center"><span>50</span></td>
                                                                <td class="text-center"><span>50</span></td>
                                                                <td><input class="form-control text-center rquantity"
                                                                        name="quantity[]" type="text" value="50"
                                                                        data-id="3971114" data-item="3971114"
                                                                        id="quantity_3971114"
                                                                        onclick="this.select();"><input
                                                                        name="product_unit[]" type="hidden"
                                                                        class="runit" value="5"><input
                                                                        name="product_base_quantity[]" type="hidden"
                                                                        class="rbase_quantity" value="50.0000"></td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm rdiscount"
                                                                        name="product_discount[]" type="hidden"
                                                                        id="discount_3971114" value="0"><span
                                                                        class="text-right sdiscount text-danger"
                                                                        id="sdiscount_3971114">0.00</span></td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm text-right rproduct_tax"
                                                                        name="product_tax[]" type="hidden"
                                                                        id="product_tax_3971114" value="1"><span
                                                                        class="text-right sproduct_tax"
                                                                        id="sproduct_tax_3971114">(0.0000) 0.00</span>
                                                                </td>
                                                                <td class="text-right"><span
                                                                        class="text-right ssubtotal"
                                                                        id="subtotal_3971114">4,500.00</span></td>
                                                                <td class="text-center"><i
                                                                        class="fa fa-times tip redel" id="3971114" title=""
                                                                        style="cursor:pointer;"
                                                                        data-original-title="Remove"></i></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div id="bottom-total" class="well well-sm" style="margin-bottom: 0;">
                                                <table class="table table-bordered table-condensed totals"
                                                    style="margin-bottom:0;">
                                                    <tbody>
                                                        <tr class="warning">
                                                            <td>
                                                                Items <span class="totals_val pull-right" id="titems">3
                                                                    (700)</span>
                                                            </td>
                                                            <td>
                                                                Total <span class="totals_val pull-right"
                                                                    id="total">249,500.00</span>
                                                            </td>
                                                            <td>
                                                                Product Tax <span class="totals_val pull-right"
                                                                    id="ttax1">0.00</span>
                                                            </td>
                                                            <td>
                                                                Surcharges <span class="totals_val pull-right"
                                                                    id="trs">0.00</span>
                                                            </td>
                                                            <td>
                                                                Order Tax <span class="totals_val pull-right"
                                                                    id="ttax2">0.00</span>
                                                            </td>
                                                            <td>
                                                                Return Amount <span class="totals_val pull-right"
                                                                    id="gtotal">249,500.00</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div style="height:15px; clear: both;"></div>
                                        <div class="col-md-12">
                                            <div class="alert alert-warning">
                                                <p>Payment Status: <strong>pending</strong> &amp; Paid Amount
                                                    <strong>0.00</strong>
                                                </p>
                                                <p>Please adjust payments for the purchase manually</p>
                                            </div>
                                        </div>

                                        <input type="hidden" name="total_items" value="700" id="total_items"
                                            required="required" data-bv-field="total_items">
                                        <input type="hidden" name="order_tax" value="1" id="retax2" required="required"
                                            data-bv-field="order_tax">
                                        <input type="hidden" name="discount" value="" id="rediscount" required="required"
                                            data-bv-field="discount">

                                        <div class="row" id="bt">
                                            <div class="col-md-12">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="renote">Return Note</label>
                                                        <div class="redactor_box">
                                                            <ul class="redactor_toolbar" id="redactor_toolbar_0">
                                                                <div class="redactor_dropdown redactor_dropdown_box_formatting"
                                                                    style="display: none;"><a href="#"
                                                                        class=" redactor_dropdown_p" tabindex="-1">Normal
                                                                        text</a><a href="#"
                                                                        class="redactor_format_pre redactor_dropdown_pre"
                                                                        tabindex="-1">Code</a><a href="#"
                                                                        class="redactor_format_h3 redactor_dropdown_h3"
                                                                        tabindex="-1">Header 3</a><a href="#"
                                                                        class="redactor_format_h4 redactor_dropdown_h4"
                                                                        tabindex="-1">Header 4</a></div>
                                                                <li><a href="javascript:;" title="Formatting" tabindex="-1"
                                                                        class="redactor_btn redactor_btn_formatting"></a>
                                                                </li>
                                                                <li class="redactor_separator"></li>
                                                                <li><a href="javascript:;" title="Align text to the left"
                                                                        tabindex="-1"
                                                                        class="redactor_btn redactor_btn_alignleft"></a>
                                                                </li>
                                                                <li><a href="javascript:;" title="Center text" tabindex="-1"
                                                                        class="redactor_btn redactor_btn_aligncenter"></a>
                                                                </li>
                                                                <li><a href="javascript:;" title="Align text to the right"
                                                                        tabindex="-1"
                                                                        class="redactor_btn redactor_btn_alignright"></a>
                                                                </li>
                                                                <li><a href="javascript:;" title="Justify text"
                                                                        tabindex="-1"
                                                                        class="redactor_btn redactor_btn_justify"></a>
                                                                </li>
                                                                <li class="redactor_separator"></li>
                                                                <li><a href="javascript:;" title="Bold" tabindex="-1"
                                                                        class="redactor_btn redactor_btn_bold"></a>
                                                                </li>
                                                                <li><a href="javascript:;" title="Italic" tabindex="-1"
                                                                        class="redactor_btn redactor_btn_italic"></a>
                                                                </li>
                                                                <li><a href="javascript:;" title="Underline" tabindex="-1"
                                                                        class="redactor_btn redactor_btn_underline"></a>
                                                                </li>
                                                                <li class="redactor_separator"></li>
                                                                <li><a href="javascript:;" title="• Unordered List"
                                                                        tabindex="-1"
                                                                        class="redactor_btn redactor_btn_unorderedlist"></a>
                                                                </li>
                                                                <li><a href="javascript:;" title="1. Ordered List"
                                                                        tabindex="-1"
                                                                        class="redactor_btn redactor_btn_orderedlist"></a>
                                                                </li>
                                                                <li class="redactor_separator"></li>
                                                                <div class="redactor_dropdown redactor_dropdown_box_link"
                                                                    style="display: none;"><a href="#"
                                                                        class=" redactor_dropdown_link"
                                                                        tabindex="-1">Insert link</a><a href="#"
                                                                        class=" redactor_dropdown_unlink"
                                                                        tabindex="-1">Unlink</a></div>
                                                                <li><a href="javascript:;" title="Link" tabindex="-1"
                                                                        class="redactor_btn redactor_btn_link"></a>
                                                                </li>
                                                                <li class="redactor_separator"></li>
                                                                <li><a href="javascript:;" title="HTML" tabindex="-1"
                                                                        class="redactor_btn redactor_btn_html"></a>
                                                                </li>
                                                            </ul>
                                                            <div class="redactor_form-control redactor_editor"
                                                                contenteditable="true" dir="ltr" style="min-height: 100px;">
                                                                <p>​</p>
                                                            </div><textarea name="note" cols="40" rows="10"
                                                                class="form-control" id="renote"
                                                                style="margin-top: 10px; height: 100px; display: none;"
                                                                dir="ltr"></textarea>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                        <div class="col-md-12">
                                            <div class="fprom-group"><input type="submit" name="add_return"
                                                    value="Submit" id="add_return" class="btn btn-primary"
                                                    style="padding: 6px 15px; margin:15px 0;">
                                            </div>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty"
                                            data-bv-for="total_items" data-bv-result="NOT_VALIDATED"
                                            style="display: none;">Please enter/select a value</small><small
                                            class="help-block" data-bv-validator="notEmpty" data-bv-for="order_tax"
                                            data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                            value</small><small class="help-block" data-bv-validator="notEmpty"
                                            data-bv-for="discount" data-bv-result="NOT_VALIDATED"
                                            style="display: none;">Please enter/select a value</small>
                                    </div>
                                </div>


                            </form>
                        </div>

                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
@endsection
