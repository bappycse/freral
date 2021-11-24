@extends('admin.layouts.master')
@section('title')
System Settings
@endsection
@section('content')
<div class="row">
   <div class="col-sm-12 col-md-12">
      <ul class="breadcrumb">
         <li><a href="#">Home</a></li>
         <li><a href="#">System Settings</a></li>
         <li class="right_log hidden-xs">
            Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> 
         </li>
      </ul>
   </div>
</div>
<div class="col-lg-12">
    
    <div class="alerts-con"></div>
    <script>
       $(document).ready(function () {
                   var timezones = ["Africa\/Abidjan","Africa\/Accra","Africa\/Addis_Ababa","Africa\/Algiers","Africa\/Asmara","Africa\/Bamako","Africa\/Bangui","Africa\/Banjul","Africa\/Bissau","Africa\/Blantyre","Africa\/Brazzaville","Africa\/Bujumbura","Africa\/Cairo","Africa\/Casablanca","Africa\/Ceuta","Africa\/Conakry","Africa\/Dakar","Africa\/Dar_es_Salaam","Africa\/Djibouti","Africa\/Douala","Africa\/El_Aaiun","Africa\/Freetown","Africa\/Gaborone","Africa\/Harare","Africa\/Johannesburg","Africa\/Juba","Africa\/Kampala","Africa\/Khartoum","Africa\/Kigali","Africa\/Kinshasa","Africa\/Lagos","Africa\/Libreville","Africa\/Lome","Africa\/Luanda","Africa\/Lubumbashi","Africa\/Lusaka","Africa\/Malabo","Africa\/Maputo","Africa\/Maseru","Africa\/Mbabane","Africa\/Mogadishu","Africa\/Monrovia","Africa\/Nairobi","Africa\/Ndjamena","Africa\/Niamey","Africa\/Nouakchott","Africa\/Ouagadougou","Africa\/Porto-Novo","Africa\/Sao_Tome","Africa\/Tripoli","Africa\/Tunis","Africa\/Windhoek","America\/Adak","America\/Anchorage","America\/Anguilla","America\/Antigua","America\/Araguaina","America\/Argentina\/Buenos_Aires","America\/Argentina\/Catamarca","America\/Argentina\/Cordoba","America\/Argentina\/Jujuy","America\/Argentina\/La_Rioja","America\/Argentina\/Mendoza","America\/Argentina\/Rio_Gallegos","America\/Argentina\/Salta","America\/Argentina\/San_Juan","America\/Argentina\/San_Luis","America\/Argentina\/Tucuman","America\/Argentina\/Ushuaia","America\/Aruba","America\/Asuncion","America\/Atikokan","America\/Bahia","America\/Bahia_Banderas","America\/Barbados","America\/Belem","America\/Belize","America\/Blanc-Sablon","America\/Boa_Vista","America\/Bogota","America\/Boise","America\/Cambridge_Bay","America\/Campo_Grande","America\/Cancun","America\/Caracas","America\/Cayenne","America\/Cayman","America\/Chicago","America\/Chihuahua","America\/Costa_Rica","America\/Creston","America\/Cuiaba","America\/Curacao","America\/Danmarkshavn","America\/Dawson","America\/Dawson_Creek","America\/Denver","America\/Detroit","America\/Dominica","America\/Edmonton","America\/Eirunepe","America\/El_Salvador","America\/Fort_Nelson","America\/Fortaleza","America\/Glace_Bay","America\/Goose_Bay","America\/Grand_Turk","America\/Grenada","America\/Guadeloupe","America\/Guatemala","America\/Guayaquil","America\/Guyana","America\/Halifax","America\/Havana","America\/Hermosillo","America\/Indiana\/Indianapolis","America\/Indiana\/Knox","America\/Indiana\/Marengo","America\/Indiana\/Petersburg","America\/Indiana\/Tell_City","America\/Indiana\/Vevay","America\/Indiana\/Vincennes","America\/Indiana\/Winamac","America\/Inuvik","America\/Iqaluit","America\/Jamaica","America\/Juneau","America\/Kentucky\/Louisville","America\/Kentucky\/Monticello","America\/Kralendijk","America\/La_Paz","America\/Lima","America\/Los_Angeles","America\/Lower_Princes","America\/Maceio","America\/Managua","America\/Manaus","America\/Marigot","America\/Martinique","America\/Matamoros","America\/Mazatlan","America\/Menominee","America\/Merida","America\/Metlakatla","America\/Mexico_City","America\/Miquelon","America\/Moncton","America\/Monterrey","America\/Montevideo","America\/Montserrat","America\/Nassau","America\/New_York","America\/Nipigon","America\/Nome","America\/Noronha","America\/North_Dakota\/Beulah","America\/North_Dakota\/Center","America\/North_Dakota\/New_Salem","America\/Nuuk","America\/Ojinaga","America\/Panama","America\/Pangnirtung","America\/Paramaribo","America\/Phoenix","America\/Port-au-Prince","America\/Port_of_Spain","America\/Porto_Velho","America\/Puerto_Rico","America\/Punta_Arenas","America\/Rainy_River","America\/Rankin_Inlet","America\/Recife","America\/Regina","America\/Resolute","America\/Rio_Branco","America\/Santarem","America\/Santiago","America\/Santo_Domingo","America\/Sao_Paulo","America\/Scoresbysund","America\/Sitka","America\/St_Barthelemy","America\/St_Johns","America\/St_Kitts","America\/St_Lucia","America\/St_Thomas","America\/St_Vincent","America\/Swift_Current","America\/Tegucigalpa","America\/Thule","America\/Thunder_Bay","America\/Tijuana","America\/Toronto","America\/Tortola","America\/Vancouver","America\/Whitehorse","America\/Winnipeg","America\/Yakutat","America\/Yellowknife","Antarctica\/Casey","Antarctica\/Davis","Antarctica\/DumontDUrville","Antarctica\/Macquarie","Antarctica\/Mawson","Antarctica\/McMurdo","Antarctica\/Palmer","Antarctica\/Rothera","Antarctica\/Syowa","Antarctica\/Troll","Antarctica\/Vostok","Arctic\/Longyearbyen","Asia\/Aden","Asia\/Almaty","Asia\/Amman","Asia\/Anadyr","Asia\/Aqtau","Asia\/Aqtobe","Asia\/Ashgabat","Asia\/Atyrau","Asia\/Baghdad","Asia\/Bahrain","Asia\/Baku","Asia\/Bangkok","Asia\/Barnaul","Asia\/Beirut","Asia\/Bishkek","Asia\/Brunei","Asia\/Chita","Asia\/Choibalsan","Asia\/Colombo","Asia\/Damascus","Asia\/Dhaka","Asia\/Dili","Asia\/Dubai","Asia\/Dushanbe","Asia\/Famagusta","Asia\/Gaza","Asia\/Hebron","Asia\/Ho_Chi_Minh","Asia\/Hong_Kong","Asia\/Hovd","Asia\/Irkutsk","Asia\/Jakarta","Asia\/Jayapura","Asia\/Jerusalem","Asia\/Kabul","Asia\/Kamchatka","Asia\/Karachi","Asia\/Kathmandu","Asia\/Khandyga","Asia\/Kolkata","Asia\/Krasnoyarsk","Asia\/Kuala_Lumpur","Asia\/Kuching","Asia\/Kuwait","Asia\/Macau","Asia\/Magadan","Asia\/Makassar","Asia\/Manila","Asia\/Muscat","Asia\/Nicosia","Asia\/Novokuznetsk","Asia\/Novosibirsk","Asia\/Omsk","Asia\/Oral","Asia\/Phnom_Penh","Asia\/Pontianak","Asia\/Pyongyang","Asia\/Qatar","Asia\/Qostanay","Asia\/Qyzylorda","Asia\/Riyadh","Asia\/Sakhalin","Asia\/Samarkand","Asia\/Seoul","Asia\/Shanghai","Asia\/Singapore","Asia\/Srednekolymsk","Asia\/Taipei","Asia\/Tashkent","Asia\/Tbilisi","Asia\/Tehran","Asia\/Thimphu","Asia\/Tokyo","Asia\/Tomsk","Asia\/Ulaanbaatar","Asia\/Urumqi","Asia\/Ust-Nera","Asia\/Vientiane","Asia\/Vladivostok","Asia\/Yakutsk","Asia\/Yangon","Asia\/Yekaterinburg","Asia\/Yerevan","Atlantic\/Azores","Atlantic\/Bermuda","Atlantic\/Canary","Atlantic\/Cape_Verde","Atlantic\/Faroe","Atlantic\/Madeira","Atlantic\/Reykjavik","Atlantic\/South_Georgia","Atlantic\/St_Helena","Atlantic\/Stanley","Australia\/Adelaide","Australia\/Brisbane","Australia\/Broken_Hill","Australia\/Darwin","Australia\/Eucla","Australia\/Hobart","Australia\/Lindeman","Australia\/Lord_Howe","Australia\/Melbourne","Australia\/Perth","Australia\/Sydney","Europe\/Amsterdam","Europe\/Andorra","Europe\/Astrakhan","Europe\/Athens","Europe\/Belgrade","Europe\/Berlin","Europe\/Bratislava","Europe\/Brussels","Europe\/Bucharest","Europe\/Budapest","Europe\/Busingen","Europe\/Chisinau","Europe\/Copenhagen","Europe\/Dublin","Europe\/Gibraltar","Europe\/Guernsey","Europe\/Helsinki","Europe\/Isle_of_Man","Europe\/Istanbul","Europe\/Jersey","Europe\/Kaliningrad","Europe\/Kiev","Europe\/Kirov","Europe\/Lisbon","Europe\/Ljubljana","Europe\/London","Europe\/Luxembourg","Europe\/Madrid","Europe\/Malta","Europe\/Mariehamn","Europe\/Minsk","Europe\/Monaco","Europe\/Moscow","Europe\/Oslo","Europe\/Paris","Europe\/Podgorica","Europe\/Prague","Europe\/Riga","Europe\/Rome","Europe\/Samara","Europe\/San_Marino","Europe\/Sarajevo","Europe\/Saratov","Europe\/Simferopol","Europe\/Skopje","Europe\/Sofia","Europe\/Stockholm","Europe\/Tallinn","Europe\/Tirane","Europe\/Ulyanovsk","Europe\/Uzhgorod","Europe\/Vaduz","Europe\/Vatican","Europe\/Vienna","Europe\/Vilnius","Europe\/Volgograd","Europe\/Warsaw","Europe\/Zagreb","Europe\/Zaporozhye","Europe\/Zurich","Indian\/Antananarivo","Indian\/Chagos","Indian\/Christmas","Indian\/Cocos","Indian\/Comoro","Indian\/Kerguelen","Indian\/Mahe","Indian\/Maldives","Indian\/Mauritius","Indian\/Mayotte","Indian\/Reunion","Pacific\/Apia","Pacific\/Auckland","Pacific\/Bougainville","Pacific\/Chatham","Pacific\/Chuuk","Pacific\/Easter","Pacific\/Efate","Pacific\/Enderbury","Pacific\/Fakaofo","Pacific\/Fiji","Pacific\/Funafuti","Pacific\/Galapagos","Pacific\/Gambier","Pacific\/Guadalcanal","Pacific\/Guam","Pacific\/Honolulu","Pacific\/Kiritimati","Pacific\/Kosrae","Pacific\/Kwajalein","Pacific\/Majuro","Pacific\/Marquesas","Pacific\/Midway","Pacific\/Nauru","Pacific\/Niue","Pacific\/Norfolk","Pacific\/Noumea","Pacific\/Pago_Pago","Pacific\/Palau","Pacific\/Pitcairn","Pacific\/Pohnpei","Pacific\/Port_Moresby","Pacific\/Rarotonga","Pacific\/Saipan","Pacific\/Tahiti","Pacific\/Tarawa","Pacific\/Tongatapu","Pacific\/Wake","Pacific\/Wallis","UTC"];
           $('#timezone').autocomplete({
               source: timezones
           });
           if ($('#protocol').val() == 'smtp') {
               $('#smtp_config').slideDown();
           } else if ($('#protocol').val() == 'sendmail') {
               $('#sendmail_config').slideDown();
           }
           $('#protocol').change(function () {
               if ($(this).val() == 'smtp') {
                   $('#sendmail_config').slideUp();
                   $('#smtp_config').slideDown();
               } else if ($(this).val() == 'sendmail') {
                   $('#smtp_config').slideUp();
                   $('#sendmail_config').slideDown();
               } else {
                   $('#smtp_config').slideUp();
                   $('#sendmail_config').slideUp();
               }
           });
           $('#overselling').change(function () {
               if ($(this).val() == 1) {
                   if ($('#accounting_method').select2("val") != 2) {
                       bootbox.alert('Overselling will only work with AVCO accounting method and the value has been changed for you.');
                       $('#accounting_method').select2("val", '2');
                   }
               }
           });
           $('#accounting_method').change(function () {
               var oam = 0, nam = $(this).val();
               if (oam != nam) {
                   bootbox.alert('You are going to change the accounting method and it will mess up your old account. We suggest you to do this only on 1st day of any month.');
               }
           });
           $('#accounting_method').change(function () {
               if ($(this).val() != 2) {
                   if ($('#overselling').select2("val") == 1) {
                       bootbox.alert('Overselling will only work with AVCO accounting method and the value has been changed for you.');
                       $('#overselling').select2("val", 0);
                   }
               }
           });
           $('#item_addition').change(function () {
               if ($(this).val() == 1) {
                   bootbox.alert('Product variants feature will not work with this option');
               }
           });
           var sac = $('#sac').val()
           if(sac == 1) {
               $('.nsac').slideUp();
           } else {
               $('.nsac').slideDown();
           }
           $('#sac').change(function () {
               if ($(this).val() == 1) {
                   $('.nsac').slideUp();
               } else {
                   $('.nsac').slideDown();
               }
           });
       });
    </script>
    <div class="box">
       <div class="box-header">
          <h2 class="blue"><i class="fa-fw fa fa-cog"></i>System Settings</h2>
          <div class="box-icon">
             <ul class="btn-tasks">
                <li class="dropdown"><a href="http://localhost/azanwholesale/admin/system_settings/paypal" class="toggle_up"><i class="icon fa fa-paypal"></i><span class="padding-right-10">Paypal</span></a></li>
                <li class="dropdown"><a href="http://localhost/azanwholesale/admin/system_settings/skrill" class="toggle_down"><i class="icon fa fa-bank"></i><span class="padding-right-10">Skrill</span></a>
                </li>
             </ul>
          </div>
       </div>
       <div class="box-content">
          <div class="row">
             <div class="col-lg-12">
                <p class="introtext">Please update the information below. The field labels marked with * are required input fields.</p>
                <form action="http://localhost/azanwholesale/admin/system_settings" data-toggle="validator" role="form" autocomplete="off" enctype="multipart/form-data" method="post" accept-charset="utf-8" novalidate="novalidate" class="bv-form">
                   <button type="submit" class="bv-hidden-submit" style="display: none; width: 0px; height: 0px;"></button>
                   <input type="hidden" name="token" value="1d026e9b2ae2a06b25c405340fd4dd9d">
                   <div class="row">
                      <div class="col-lg-12">
                         <fieldset class="scheduler-border">
                            <legend class="scheduler-border">Site Configuration</legend>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="site_name">Site Name *</label>                                    <input type="text" name="site_name" value="Azan Wholesale" class="form-control tip" id="site_name" required="required" data-original-title="" title="" data-bv-field="site_name">
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="site_name" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="language">Language *</label>                                    
                                  <div class="select2-container form-control tip" id="s2id_language" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-1">English</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen1" class="select2-offscreen">Language</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-1" id="s2id_autogen1">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen1_search" class="select2-offscreen">Language</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-1" id="s2id_autogen1_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-1">   </ul>
                                     </div>
                                  </div>
                                  <select name="language" class="form-control tip" id="language" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Language" data-bv-field="language">
                                     <option value="arabic">Arabic</option>
                                     <option value="english" selected="selected">English</option>
                                     <option value="french">French</option>
                                     <option value="german">German</option>
                                     <option value="indonesian">Indonesian</option>
                                     <option value="portuguese-brazilian">Portuguese (Brazil)</option>
                                     <option value="simplified-chinese">Simplified Chinese</option>
                                     <option value="spanish">Spanish</option>
                                     <option value="thai">Thai</option>
                                     <option value="traditional-chinese">Traditional Chinese</option>
                                     <option value="turkish">Turkish</option>
                                     <option value="vietnamese">Vietnamese</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="language" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="currency">Default Currency *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_currency" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">BDT </span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen2" class="select2-offscreen">Default Currency</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen">Default Currency</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-2">   </ul>
                                        </div>
                                     </div>
                                     <select name="currency" class="form-control tip" id="currency" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Default Currency" data-bv-field="currency">
                                        <option value="BDT" selected="selected">BDT </option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="currency" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="accounting_method">Accounting Method *</label>                                    
                                  <div class="select2-container form-control tip" id="s2id_accounting_method" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-3">FIFO (First In First Out)</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen3" class="select2-offscreen">Accounting Method</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-3" id="s2id_autogen3">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen3_search" class="select2-offscreen">Accounting Method</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-3" id="s2id_autogen3_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-3">   </ul>
                                     </div>
                                  </div>
                                  <select name="accounting_method" class="form-control tip" id="accounting_method" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Accounting Method" data-bv-field="accounting_method">
                                     <option value="0" selected="selected">FIFO (First In First Out)</option>
                                     <option value="1">LIFO (Last In First Out)</option>
                                     <option value="2">AVCO (Average Cost Method)</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="accounting_method" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="email">Default Email *</label>
                                  <input type="text" name="email" value="ms.azanenterprise@gmail.com" class="form-control tip" required="required" id="email" data-original-title="" title="" data-bv-field="email">
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="email" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="customer_group">Default Customer Group *</label>
                                  <div class="select2-container form-control tip" id="s2id_customer_group" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-4">General</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen4" class="select2-offscreen">Default Customer Group</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-4" id="s2id_autogen4">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen4_search" class="select2-offscreen">Default Customer Group</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-4" id="s2id_autogen4_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-4">   </ul>
                                     </div>
                                  </div>
                                  <select name="customer_group" class="form-control tip" id="customer_group" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Default Customer Group" data-bv-field="customer_group">
                                     <option value="1" selected="selected">General</option>
                                     <option value="2">Reseller</option>
                                     <option value="3">Distributor</option>
                                     <option value="4">New Customer (+10)</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="customer_group" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="price_group">Default Price Group *</label>
                                  <div class="select2-container form-control tip" id="s2id_price_group" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-5">Default</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen5" class="select2-offscreen">Default Price Group</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-5" id="s2id_autogen5">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen5_search" class="select2-offscreen">Default Price Group</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-5" id="s2id_autogen5_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-5">   </ul>
                                     </div>
                                  </div>
                                  <select name="price_group" class="form-control tip" id="price_group" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Default Price Group" data-bv-field="price_group">
                                     <option value="1" selected="selected">Default</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="price_group" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="mmode">Maintenance Mode *</label>                            
                                  <div class="controls">
                                     <div class="select2-container tip form-control" id="s2id_mmode" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-6">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen6" class="select2-offscreen">Maintenance Mode</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-6" id="s2id_autogen6">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen6_search" class="select2-offscreen">Maintenance Mode</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-6" id="s2id_autogen6_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-6">   </ul>
                                        </div>
                                     </div>
                                     <select name="mmode" class="tip form-control" required="required" id="mmode" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Maintenance Mode" data-bv-field="mmode">
                                        <option value="0" selected="selected">No</option>
                                        <option value="1">Yes</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="mmode" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="theme">Theme *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_theme" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-7">Default</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen7" class="select2-offscreen">Theme</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-7" id="s2id_autogen7">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen7_search" class="select2-offscreen">Theme</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-7" id="s2id_autogen7_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-7">   </ul>
                                        </div>
                                     </div>
                                     <select name="theme" id="theme" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Theme" data-bv-field="theme">
                                        <option value="default" selected="selected">Default</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="theme" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="rtl">RTL Support *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_rtl" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-8">Disable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen8" class="select2-offscreen">RTL Support</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-8" id="s2id_autogen8">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen8_search" class="select2-offscreen">RTL Support</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-8" id="s2id_autogen8_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-8">   </ul>
                                        </div>
                                     </div>
                                     <select name="rtl" id="rtl" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="RTL Support" data-bv-field="rtl">
                                        <option value="0" selected="selected">Disable</option>
                                        <option value="1">Enable</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="rtl" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="captcha">Login Captcha *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_captcha" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-9">Disable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen9" class="select2-offscreen">Login Captcha</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-9" id="s2id_autogen9">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen9_search" class="select2-offscreen">Login Captcha</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-9" id="s2id_autogen9_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-9">   </ul>
                                        </div>
                                     </div>
                                     <select name="captcha" id="captcha" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Login Captcha" data-bv-field="captcha">
                                        <option value="0" selected="selected">Disable</option>
                                        <option value="1">Enable</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="captcha" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="disable_editing">Number of days to disable editing *</label>
                                  <input type="text" name="disable_editing" value="90" class="form-control tip" id="disable_editing" required="required" data-original-title="" title="" data-bv-field="disable_editing">
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="disable_editing" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="rows_per_page">Rows per page *</label>
                                  <div class="select2-container form-control tip" id="s2id_rows_per_page" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-10">25</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen10" class="select2-offscreen">Rows per page</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-10" id="s2id_autogen10">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen10_search" class="select2-offscreen">Rows per page</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-10" id="s2id_autogen10_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-10">   </ul>
                                     </div>
                                  </div>
                                  <select name="rows_per_page" id="rows_per_page" class="form-control tip" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Rows per page" data-bv-field="rows_per_page">
                                     <option value="10">10</option>
                                     <option value="25" selected="selected">25</option>
                                     <option value="50">50</option>
                                     <option value="100">100</option>
                                     <option value="-1">All (Not Recommended)</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="rows_per_page" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="dateformat">Date Format *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_dateformat" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-11">dd/mm/yyyy</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen11" class="select2-offscreen">Date Format</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-11" id="s2id_autogen11">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen11_search" class="select2-offscreen">Date Format</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-11" id="s2id_autogen11_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-11">   </ul>
                                        </div>
                                     </div>
                                     <select name="dateformat" id="dateformat" class="form-control tip" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Date Format" data-bv-field="dateformat">
                                        <option value="1">mm-dd-yyyy</option>
                                        <option value="2">mm/dd/yyyy</option>
                                        <option value="3">mm.dd.yyyy</option>
                                        <option value="4">dd-mm-yyyy</option>
                                        <option value="5" selected="selected">dd/mm/yyyy</option>
                                        <option value="6">dd.mm.yyyy</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="dateformat" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="timezone">Timezone *</label>
                                  <div class="select2-container form-control tip ui-autocomplete-input" id="s2id_timezone" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-12">Asia/Dhaka</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen12" class="select2-offscreen">Timezone</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-12" id="s2id_autogen12">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen12_search" class="select2-offscreen">Timezone</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-12" id="s2id_autogen12_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-12">   </ul>
                                     </div>
                                  </div>
                                  <select name="timezone" class="form-control tip ui-autocomplete-input" id="timezone" required="required" autocomplete="off" tabindex="-1" title="" style="display: none;" data-original-title="Timezone" data-bv-field="timezone">
                                     <option value="Africa/Abidjan">Africa/Abidjan</option>
                                     <option value="Africa/Accra">Africa/Accra</option>
                                     <option value="Africa/Addis_Ababa">Africa/Addis_Ababa</option>
                                     <option value="Africa/Algiers">Africa/Algiers</option>
                                     <option value="Africa/Asmara">Africa/Asmara</option>
                                     <option value="Africa/Bamako">Africa/Bamako</option>
                                     <option value="Africa/Bangui">Africa/Bangui</option>
                                     <option value="Africa/Banjul">Africa/Banjul</option>
                                     <option value="Africa/Bissau">Africa/Bissau</option>
                                     <option value="Africa/Blantyre">Africa/Blantyre</option>
                                     <option value="Africa/Brazzaville">Africa/Brazzaville</option>
                                     <option value="Africa/Bujumbura">Africa/Bujumbura</option>
                                     <option value="Africa/Cairo">Africa/Cairo</option>
                                     <option value="Africa/Casablanca">Africa/Casablanca</option>
                                     <option value="Africa/Ceuta">Africa/Ceuta</option>
                                     <option value="Africa/Conakry">Africa/Conakry</option>
                                     <option value="Africa/Dakar">Africa/Dakar</option>
                                     <option value="Africa/Dar_es_Salaam">Africa/Dar_es_Salaam</option>
                                     <option value="Africa/Djibouti">Africa/Djibouti</option>
                                     <option value="Africa/Douala">Africa/Douala</option>
                                     <option value="Africa/El_Aaiun">Africa/El_Aaiun</option>
                                     <option value="Africa/Freetown">Africa/Freetown</option>
                                     <option value="Africa/Gaborone">Africa/Gaborone</option>
                                     <option value="Africa/Harare">Africa/Harare</option>
                                     <option value="Africa/Johannesburg">Africa/Johannesburg</option>
                                     <option value="Africa/Juba">Africa/Juba</option>
                                     <option value="Africa/Kampala">Africa/Kampala</option>
                                     <option value="Africa/Khartoum">Africa/Khartoum</option>
                                     <option value="Africa/Kigali">Africa/Kigali</option>
                                     <option value="Africa/Kinshasa">Africa/Kinshasa</option>
                                     <option value="Africa/Lagos">Africa/Lagos</option>
                                     <option value="Africa/Libreville">Africa/Libreville</option>
                                     <option value="Africa/Lome">Africa/Lome</option>
                                     <option value="Africa/Luanda">Africa/Luanda</option>
                                     <option value="Africa/Lubumbashi">Africa/Lubumbashi</option>
                                     <option value="Africa/Lusaka">Africa/Lusaka</option>
                                     <option value="Africa/Malabo">Africa/Malabo</option>
                                     <option value="Africa/Maputo">Africa/Maputo</option>
                                     <option value="Africa/Maseru">Africa/Maseru</option>
                                     <option value="Africa/Mbabane">Africa/Mbabane</option>
                                     <option value="Africa/Mogadishu">Africa/Mogadishu</option>
                                     <option value="Africa/Monrovia">Africa/Monrovia</option>
                                     <option value="Africa/Nairobi">Africa/Nairobi</option>
                                     <option value="Africa/Ndjamena">Africa/Ndjamena</option>
                                     <option value="Africa/Niamey">Africa/Niamey</option>
                                     <option value="Africa/Nouakchott">Africa/Nouakchott</option>
                                     <option value="Africa/Ouagadougou">Africa/Ouagadougou</option>
                                     <option value="Africa/Porto-Novo">Africa/Porto-Novo</option>
                                     <option value="Africa/Sao_Tome">Africa/Sao_Tome</option>
                                     <option value="Africa/Tripoli">Africa/Tripoli</option>
                                     <option value="Africa/Tunis">Africa/Tunis</option>
                                     <option value="Africa/Windhoek">Africa/Windhoek</option>
                                     <option value="America/Adak">America/Adak</option>
                                     <option value="America/Anchorage">America/Anchorage</option>
                                     <option value="America/Anguilla">America/Anguilla</option>
                                     <option value="America/Antigua">America/Antigua</option>
                                     <option value="America/Araguaina">America/Araguaina</option>
                                     <option value="America/Argentina/Buenos_Aires">America/Argentina/Buenos_Aires</option>
                                     <option value="America/Argentina/Catamarca">America/Argentina/Catamarca</option>
                                     <option value="America/Argentina/Cordoba">America/Argentina/Cordoba</option>
                                     <option value="America/Argentina/Jujuy">America/Argentina/Jujuy</option>
                                     <option value="America/Argentina/La_Rioja">America/Argentina/La_Rioja</option>
                                     <option value="America/Argentina/Mendoza">America/Argentina/Mendoza</option>
                                     <option value="America/Argentina/Rio_Gallegos">America/Argentina/Rio_Gallegos</option>
                                     <option value="America/Argentina/Salta">America/Argentina/Salta</option>
                                     <option value="America/Argentina/San_Juan">America/Argentina/San_Juan</option>
                                     <option value="America/Argentina/San_Luis">America/Argentina/San_Luis</option>
                                     <option value="America/Argentina/Tucuman">America/Argentina/Tucuman</option>
                                     <option value="America/Argentina/Ushuaia">America/Argentina/Ushuaia</option>
                                     <option value="America/Aruba">America/Aruba</option>
                                     <option value="America/Asuncion">America/Asuncion</option>
                                     <option value="America/Atikokan">America/Atikokan</option>
                                     <option value="America/Bahia">America/Bahia</option>
                                     <option value="America/Bahia_Banderas">America/Bahia_Banderas</option>
                                     <option value="America/Barbados">America/Barbados</option>
                                     <option value="America/Belem">America/Belem</option>
                                     <option value="America/Belize">America/Belize</option>
                                     <option value="America/Blanc-Sablon">America/Blanc-Sablon</option>
                                     <option value="America/Boa_Vista">America/Boa_Vista</option>
                                     <option value="America/Bogota">America/Bogota</option>
                                     <option value="America/Boise">America/Boise</option>
                                     <option value="America/Cambridge_Bay">America/Cambridge_Bay</option>
                                     <option value="America/Campo_Grande">America/Campo_Grande</option>
                                     <option value="America/Cancun">America/Cancun</option>
                                     <option value="America/Caracas">America/Caracas</option>
                                     <option value="America/Cayenne">America/Cayenne</option>
                                     <option value="America/Cayman">America/Cayman</option>
                                     <option value="America/Chicago">America/Chicago</option>
                                     <option value="America/Chihuahua">America/Chihuahua</option>
                                     <option value="America/Costa_Rica">America/Costa_Rica</option>
                                     <option value="America/Creston">America/Creston</option>
                                     <option value="America/Cuiaba">America/Cuiaba</option>
                                     <option value="America/Curacao">America/Curacao</option>
                                     <option value="America/Danmarkshavn">America/Danmarkshavn</option>
                                     <option value="America/Dawson">America/Dawson</option>
                                     <option value="America/Dawson_Creek">America/Dawson_Creek</option>
                                     <option value="America/Denver">America/Denver</option>
                                     <option value="America/Detroit">America/Detroit</option>
                                     <option value="America/Dominica">America/Dominica</option>
                                     <option value="America/Edmonton">America/Edmonton</option>
                                     <option value="America/Eirunepe">America/Eirunepe</option>
                                     <option value="America/El_Salvador">America/El_Salvador</option>
                                     <option value="America/Fort_Nelson">America/Fort_Nelson</option>
                                     <option value="America/Fortaleza">America/Fortaleza</option>
                                     <option value="America/Glace_Bay">America/Glace_Bay</option>
                                     <option value="America/Goose_Bay">America/Goose_Bay</option>
                                     <option value="America/Grand_Turk">America/Grand_Turk</option>
                                     <option value="America/Grenada">America/Grenada</option>
                                     <option value="America/Guadeloupe">America/Guadeloupe</option>
                                     <option value="America/Guatemala">America/Guatemala</option>
                                     <option value="America/Guayaquil">America/Guayaquil</option>
                                     <option value="America/Guyana">America/Guyana</option>
                                     <option value="America/Halifax">America/Halifax</option>
                                     <option value="America/Havana">America/Havana</option>
                                     <option value="America/Hermosillo">America/Hermosillo</option>
                                     <option value="America/Indiana/Indianapolis">America/Indiana/Indianapolis</option>
                                     <option value="America/Indiana/Knox">America/Indiana/Knox</option>
                                     <option value="America/Indiana/Marengo">America/Indiana/Marengo</option>
                                     <option value="America/Indiana/Petersburg">America/Indiana/Petersburg</option>
                                     <option value="America/Indiana/Tell_City">America/Indiana/Tell_City</option>
                                     <option value="America/Indiana/Vevay">America/Indiana/Vevay</option>
                                     <option value="America/Indiana/Vincennes">America/Indiana/Vincennes</option>
                                     <option value="America/Indiana/Winamac">America/Indiana/Winamac</option>
                                     <option value="America/Inuvik">America/Inuvik</option>
                                     <option value="America/Iqaluit">America/Iqaluit</option>
                                     <option value="America/Jamaica">America/Jamaica</option>
                                     <option value="America/Juneau">America/Juneau</option>
                                     <option value="America/Kentucky/Louisville">America/Kentucky/Louisville</option>
                                     <option value="America/Kentucky/Monticello">America/Kentucky/Monticello</option>
                                     <option value="America/Kralendijk">America/Kralendijk</option>
                                     <option value="America/La_Paz">America/La_Paz</option>
                                     <option value="America/Lima">America/Lima</option>
                                     <option value="America/Los_Angeles">America/Los_Angeles</option>
                                     <option value="America/Lower_Princes">America/Lower_Princes</option>
                                     <option value="America/Maceio">America/Maceio</option>
                                     <option value="America/Managua">America/Managua</option>
                                     <option value="America/Manaus">America/Manaus</option>
                                     <option value="America/Marigot">America/Marigot</option>
                                     <option value="America/Martinique">America/Martinique</option>
                                     <option value="America/Matamoros">America/Matamoros</option>
                                     <option value="America/Mazatlan">America/Mazatlan</option>
                                     <option value="America/Menominee">America/Menominee</option>
                                     <option value="America/Merida">America/Merida</option>
                                     <option value="America/Metlakatla">America/Metlakatla</option>
                                     <option value="America/Mexico_City">America/Mexico_City</option>
                                     <option value="America/Miquelon">America/Miquelon</option>
                                     <option value="America/Moncton">America/Moncton</option>
                                     <option value="America/Monterrey">America/Monterrey</option>
                                     <option value="America/Montevideo">America/Montevideo</option>
                                     <option value="America/Montserrat">America/Montserrat</option>
                                     <option value="America/Nassau">America/Nassau</option>
                                     <option value="America/New_York">America/New_York</option>
                                     <option value="America/Nipigon">America/Nipigon</option>
                                     <option value="America/Nome">America/Nome</option>
                                     <option value="America/Noronha">America/Noronha</option>
                                     <option value="America/North_Dakota/Beulah">America/North_Dakota/Beulah</option>
                                     <option value="America/North_Dakota/Center">America/North_Dakota/Center</option>
                                     <option value="America/North_Dakota/New_Salem">America/North_Dakota/New_Salem</option>
                                     <option value="America/Nuuk">America/Nuuk</option>
                                     <option value="America/Ojinaga">America/Ojinaga</option>
                                     <option value="America/Panama">America/Panama</option>
                                     <option value="America/Pangnirtung">America/Pangnirtung</option>
                                     <option value="America/Paramaribo">America/Paramaribo</option>
                                     <option value="America/Phoenix">America/Phoenix</option>
                                     <option value="America/Port-au-Prince">America/Port-au-Prince</option>
                                     <option value="America/Port_of_Spain">America/Port_of_Spain</option>
                                     <option value="America/Porto_Velho">America/Porto_Velho</option>
                                     <option value="America/Puerto_Rico">America/Puerto_Rico</option>
                                     <option value="America/Punta_Arenas">America/Punta_Arenas</option>
                                     <option value="America/Rainy_River">America/Rainy_River</option>
                                     <option value="America/Rankin_Inlet">America/Rankin_Inlet</option>
                                     <option value="America/Recife">America/Recife</option>
                                     <option value="America/Regina">America/Regina</option>
                                     <option value="America/Resolute">America/Resolute</option>
                                     <option value="America/Rio_Branco">America/Rio_Branco</option>
                                     <option value="America/Santarem">America/Santarem</option>
                                     <option value="America/Santiago">America/Santiago</option>
                                     <option value="America/Santo_Domingo">America/Santo_Domingo</option>
                                     <option value="America/Sao_Paulo">America/Sao_Paulo</option>
                                     <option value="America/Scoresbysund">America/Scoresbysund</option>
                                     <option value="America/Sitka">America/Sitka</option>
                                     <option value="America/St_Barthelemy">America/St_Barthelemy</option>
                                     <option value="America/St_Johns">America/St_Johns</option>
                                     <option value="America/St_Kitts">America/St_Kitts</option>
                                     <option value="America/St_Lucia">America/St_Lucia</option>
                                     <option value="America/St_Thomas">America/St_Thomas</option>
                                     <option value="America/St_Vincent">America/St_Vincent</option>
                                     <option value="America/Swift_Current">America/Swift_Current</option>
                                     <option value="America/Tegucigalpa">America/Tegucigalpa</option>
                                     <option value="America/Thule">America/Thule</option>
                                     <option value="America/Thunder_Bay">America/Thunder_Bay</option>
                                     <option value="America/Tijuana">America/Tijuana</option>
                                     <option value="America/Toronto">America/Toronto</option>
                                     <option value="America/Tortola">America/Tortola</option>
                                     <option value="America/Vancouver">America/Vancouver</option>
                                     <option value="America/Whitehorse">America/Whitehorse</option>
                                     <option value="America/Winnipeg">America/Winnipeg</option>
                                     <option value="America/Yakutat">America/Yakutat</option>
                                     <option value="America/Yellowknife">America/Yellowknife</option>
                                     <option value="Antarctica/Casey">Antarctica/Casey</option>
                                     <option value="Antarctica/Davis">Antarctica/Davis</option>
                                     <option value="Antarctica/DumontDUrville">Antarctica/DumontDUrville</option>
                                     <option value="Antarctica/Macquarie">Antarctica/Macquarie</option>
                                     <option value="Antarctica/Mawson">Antarctica/Mawson</option>
                                     <option value="Antarctica/McMurdo">Antarctica/McMurdo</option>
                                     <option value="Antarctica/Palmer">Antarctica/Palmer</option>
                                     <option value="Antarctica/Rothera">Antarctica/Rothera</option>
                                     <option value="Antarctica/Syowa">Antarctica/Syowa</option>
                                     <option value="Antarctica/Troll">Antarctica/Troll</option>
                                     <option value="Antarctica/Vostok">Antarctica/Vostok</option>
                                     <option value="Arctic/Longyearbyen">Arctic/Longyearbyen</option>
                                     <option value="Asia/Aden">Asia/Aden</option>
                                     <option value="Asia/Almaty">Asia/Almaty</option>
                                     <option value="Asia/Amman">Asia/Amman</option>
                                     <option value="Asia/Anadyr">Asia/Anadyr</option>
                                     <option value="Asia/Aqtau">Asia/Aqtau</option>
                                     <option value="Asia/Aqtobe">Asia/Aqtobe</option>
                                     <option value="Asia/Ashgabat">Asia/Ashgabat</option>
                                     <option value="Asia/Atyrau">Asia/Atyrau</option>
                                     <option value="Asia/Baghdad">Asia/Baghdad</option>
                                     <option value="Asia/Bahrain">Asia/Bahrain</option>
                                     <option value="Asia/Baku">Asia/Baku</option>
                                     <option value="Asia/Bangkok">Asia/Bangkok</option>
                                     <option value="Asia/Barnaul">Asia/Barnaul</option>
                                     <option value="Asia/Beirut">Asia/Beirut</option>
                                     <option value="Asia/Bishkek">Asia/Bishkek</option>
                                     <option value="Asia/Brunei">Asia/Brunei</option>
                                     <option value="Asia/Chita">Asia/Chita</option>
                                     <option value="Asia/Choibalsan">Asia/Choibalsan</option>
                                     <option value="Asia/Colombo">Asia/Colombo</option>
                                     <option value="Asia/Damascus">Asia/Damascus</option>
                                     <option value="Asia/Dhaka" selected="selected">Asia/Dhaka</option>
                                     <option value="Asia/Dili">Asia/Dili</option>
                                     <option value="Asia/Dubai">Asia/Dubai</option>
                                     <option value="Asia/Dushanbe">Asia/Dushanbe</option>
                                     <option value="Asia/Famagusta">Asia/Famagusta</option>
                                     <option value="Asia/Gaza">Asia/Gaza</option>
                                     <option value="Asia/Hebron">Asia/Hebron</option>
                                     <option value="Asia/Ho_Chi_Minh">Asia/Ho_Chi_Minh</option>
                                     <option value="Asia/Hong_Kong">Asia/Hong_Kong</option>
                                     <option value="Asia/Hovd">Asia/Hovd</option>
                                     <option value="Asia/Irkutsk">Asia/Irkutsk</option>
                                     <option value="Asia/Jakarta">Asia/Jakarta</option>
                                     <option value="Asia/Jayapura">Asia/Jayapura</option>
                                     <option value="Asia/Jerusalem">Asia/Jerusalem</option>
                                     <option value="Asia/Kabul">Asia/Kabul</option>
                                     <option value="Asia/Kamchatka">Asia/Kamchatka</option>
                                     <option value="Asia/Karachi">Asia/Karachi</option>
                                     <option value="Asia/Kathmandu">Asia/Kathmandu</option>
                                     <option value="Asia/Khandyga">Asia/Khandyga</option>
                                     <option value="Asia/Kolkata">Asia/Kolkata</option>
                                     <option value="Asia/Krasnoyarsk">Asia/Krasnoyarsk</option>
                                     <option value="Asia/Kuala_Lumpur">Asia/Kuala_Lumpur</option>
                                     <option value="Asia/Kuching">Asia/Kuching</option>
                                     <option value="Asia/Kuwait">Asia/Kuwait</option>
                                     <option value="Asia/Macau">Asia/Macau</option>
                                     <option value="Asia/Magadan">Asia/Magadan</option>
                                     <option value="Asia/Makassar">Asia/Makassar</option>
                                     <option value="Asia/Manila">Asia/Manila</option>
                                     <option value="Asia/Muscat">Asia/Muscat</option>
                                     <option value="Asia/Nicosia">Asia/Nicosia</option>
                                     <option value="Asia/Novokuznetsk">Asia/Novokuznetsk</option>
                                     <option value="Asia/Novosibirsk">Asia/Novosibirsk</option>
                                     <option value="Asia/Omsk">Asia/Omsk</option>
                                     <option value="Asia/Oral">Asia/Oral</option>
                                     <option value="Asia/Phnom_Penh">Asia/Phnom_Penh</option>
                                     <option value="Asia/Pontianak">Asia/Pontianak</option>
                                     <option value="Asia/Pyongyang">Asia/Pyongyang</option>
                                     <option value="Asia/Qatar">Asia/Qatar</option>
                                     <option value="Asia/Qostanay">Asia/Qostanay</option>
                                     <option value="Asia/Qyzylorda">Asia/Qyzylorda</option>
                                     <option value="Asia/Riyadh">Asia/Riyadh</option>
                                     <option value="Asia/Sakhalin">Asia/Sakhalin</option>
                                     <option value="Asia/Samarkand">Asia/Samarkand</option>
                                     <option value="Asia/Seoul">Asia/Seoul</option>
                                     <option value="Asia/Shanghai">Asia/Shanghai</option>
                                     <option value="Asia/Singapore">Asia/Singapore</option>
                                     <option value="Asia/Srednekolymsk">Asia/Srednekolymsk</option>
                                     <option value="Asia/Taipei">Asia/Taipei</option>
                                     <option value="Asia/Tashkent">Asia/Tashkent</option>
                                     <option value="Asia/Tbilisi">Asia/Tbilisi</option>
                                     <option value="Asia/Tehran">Asia/Tehran</option>
                                     <option value="Asia/Thimphu">Asia/Thimphu</option>
                                     <option value="Asia/Tokyo">Asia/Tokyo</option>
                                     <option value="Asia/Tomsk">Asia/Tomsk</option>
                                     <option value="Asia/Ulaanbaatar">Asia/Ulaanbaatar</option>
                                     <option value="Asia/Urumqi">Asia/Urumqi</option>
                                     <option value="Asia/Ust-Nera">Asia/Ust-Nera</option>
                                     <option value="Asia/Vientiane">Asia/Vientiane</option>
                                     <option value="Asia/Vladivostok">Asia/Vladivostok</option>
                                     <option value="Asia/Yakutsk">Asia/Yakutsk</option>
                                     <option value="Asia/Yangon">Asia/Yangon</option>
                                     <option value="Asia/Yekaterinburg">Asia/Yekaterinburg</option>
                                     <option value="Asia/Yerevan">Asia/Yerevan</option>
                                     <option value="Atlantic/Azores">Atlantic/Azores</option>
                                     <option value="Atlantic/Bermuda">Atlantic/Bermuda</option>
                                     <option value="Atlantic/Canary">Atlantic/Canary</option>
                                     <option value="Atlantic/Cape_Verde">Atlantic/Cape_Verde</option>
                                     <option value="Atlantic/Faroe">Atlantic/Faroe</option>
                                     <option value="Atlantic/Madeira">Atlantic/Madeira</option>
                                     <option value="Atlantic/Reykjavik">Atlantic/Reykjavik</option>
                                     <option value="Atlantic/South_Georgia">Atlantic/South_Georgia</option>
                                     <option value="Atlantic/St_Helena">Atlantic/St_Helena</option>
                                     <option value="Atlantic/Stanley">Atlantic/Stanley</option>
                                     <option value="Australia/Adelaide">Australia/Adelaide</option>
                                     <option value="Australia/Brisbane">Australia/Brisbane</option>
                                     <option value="Australia/Broken_Hill">Australia/Broken_Hill</option>
                                     <option value="Australia/Darwin">Australia/Darwin</option>
                                     <option value="Australia/Eucla">Australia/Eucla</option>
                                     <option value="Australia/Hobart">Australia/Hobart</option>
                                     <option value="Australia/Lindeman">Australia/Lindeman</option>
                                     <option value="Australia/Lord_Howe">Australia/Lord_Howe</option>
                                     <option value="Australia/Melbourne">Australia/Melbourne</option>
                                     <option value="Australia/Perth">Australia/Perth</option>
                                     <option value="Australia/Sydney">Australia/Sydney</option>
                                     <option value="Europe/Amsterdam">Europe/Amsterdam</option>
                                     <option value="Europe/Andorra">Europe/Andorra</option>
                                     <option value="Europe/Astrakhan">Europe/Astrakhan</option>
                                     <option value="Europe/Athens">Europe/Athens</option>
                                     <option value="Europe/Belgrade">Europe/Belgrade</option>
                                     <option value="Europe/Berlin">Europe/Berlin</option>
                                     <option value="Europe/Bratislava">Europe/Bratislava</option>
                                     <option value="Europe/Brussels">Europe/Brussels</option>
                                     <option value="Europe/Bucharest">Europe/Bucharest</option>
                                     <option value="Europe/Budapest">Europe/Budapest</option>
                                     <option value="Europe/Busingen">Europe/Busingen</option>
                                     <option value="Europe/Chisinau">Europe/Chisinau</option>
                                     <option value="Europe/Copenhagen">Europe/Copenhagen</option>
                                     <option value="Europe/Dublin">Europe/Dublin</option>
                                     <option value="Europe/Gibraltar">Europe/Gibraltar</option>
                                     <option value="Europe/Guernsey">Europe/Guernsey</option>
                                     <option value="Europe/Helsinki">Europe/Helsinki</option>
                                     <option value="Europe/Isle_of_Man">Europe/Isle_of_Man</option>
                                     <option value="Europe/Istanbul">Europe/Istanbul</option>
                                     <option value="Europe/Jersey">Europe/Jersey</option>
                                     <option value="Europe/Kaliningrad">Europe/Kaliningrad</option>
                                     <option value="Europe/Kiev">Europe/Kiev</option>
                                     <option value="Europe/Kirov">Europe/Kirov</option>
                                     <option value="Europe/Lisbon">Europe/Lisbon</option>
                                     <option value="Europe/Ljubljana">Europe/Ljubljana</option>
                                     <option value="Europe/London">Europe/London</option>
                                     <option value="Europe/Luxembourg">Europe/Luxembourg</option>
                                     <option value="Europe/Madrid">Europe/Madrid</option>
                                     <option value="Europe/Malta">Europe/Malta</option>
                                     <option value="Europe/Mariehamn">Europe/Mariehamn</option>
                                     <option value="Europe/Minsk">Europe/Minsk</option>
                                     <option value="Europe/Monaco">Europe/Monaco</option>
                                     <option value="Europe/Moscow">Europe/Moscow</option>
                                     <option value="Europe/Oslo">Europe/Oslo</option>
                                     <option value="Europe/Paris">Europe/Paris</option>
                                     <option value="Europe/Podgorica">Europe/Podgorica</option>
                                     <option value="Europe/Prague">Europe/Prague</option>
                                     <option value="Europe/Riga">Europe/Riga</option>
                                     <option value="Europe/Rome">Europe/Rome</option>
                                     <option value="Europe/Samara">Europe/Samara</option>
                                     <option value="Europe/San_Marino">Europe/San_Marino</option>
                                     <option value="Europe/Sarajevo">Europe/Sarajevo</option>
                                     <option value="Europe/Saratov">Europe/Saratov</option>
                                     <option value="Europe/Simferopol">Europe/Simferopol</option>
                                     <option value="Europe/Skopje">Europe/Skopje</option>
                                     <option value="Europe/Sofia">Europe/Sofia</option>
                                     <option value="Europe/Stockholm">Europe/Stockholm</option>
                                     <option value="Europe/Tallinn">Europe/Tallinn</option>
                                     <option value="Europe/Tirane">Europe/Tirane</option>
                                     <option value="Europe/Ulyanovsk">Europe/Ulyanovsk</option>
                                     <option value="Europe/Uzhgorod">Europe/Uzhgorod</option>
                                     <option value="Europe/Vaduz">Europe/Vaduz</option>
                                     <option value="Europe/Vatican">Europe/Vatican</option>
                                     <option value="Europe/Vienna">Europe/Vienna</option>
                                     <option value="Europe/Vilnius">Europe/Vilnius</option>
                                     <option value="Europe/Volgograd">Europe/Volgograd</option>
                                     <option value="Europe/Warsaw">Europe/Warsaw</option>
                                     <option value="Europe/Zagreb">Europe/Zagreb</option>
                                     <option value="Europe/Zaporozhye">Europe/Zaporozhye</option>
                                     <option value="Europe/Zurich">Europe/Zurich</option>
                                     <option value="Indian/Antananarivo">Indian/Antananarivo</option>
                                     <option value="Indian/Chagos">Indian/Chagos</option>
                                     <option value="Indian/Christmas">Indian/Christmas</option>
                                     <option value="Indian/Cocos">Indian/Cocos</option>
                                     <option value="Indian/Comoro">Indian/Comoro</option>
                                     <option value="Indian/Kerguelen">Indian/Kerguelen</option>
                                     <option value="Indian/Mahe">Indian/Mahe</option>
                                     <option value="Indian/Maldives">Indian/Maldives</option>
                                     <option value="Indian/Mauritius">Indian/Mauritius</option>
                                     <option value="Indian/Mayotte">Indian/Mayotte</option>
                                     <option value="Indian/Reunion">Indian/Reunion</option>
                                     <option value="Pacific/Apia">Pacific/Apia</option>
                                     <option value="Pacific/Auckland">Pacific/Auckland</option>
                                     <option value="Pacific/Bougainville">Pacific/Bougainville</option>
                                     <option value="Pacific/Chatham">Pacific/Chatham</option>
                                     <option value="Pacific/Chuuk">Pacific/Chuuk</option>
                                     <option value="Pacific/Easter">Pacific/Easter</option>
                                     <option value="Pacific/Efate">Pacific/Efate</option>
                                     <option value="Pacific/Enderbury">Pacific/Enderbury</option>
                                     <option value="Pacific/Fakaofo">Pacific/Fakaofo</option>
                                     <option value="Pacific/Fiji">Pacific/Fiji</option>
                                     <option value="Pacific/Funafuti">Pacific/Funafuti</option>
                                     <option value="Pacific/Galapagos">Pacific/Galapagos</option>
                                     <option value="Pacific/Gambier">Pacific/Gambier</option>
                                     <option value="Pacific/Guadalcanal">Pacific/Guadalcanal</option>
                                     <option value="Pacific/Guam">Pacific/Guam</option>
                                     <option value="Pacific/Honolulu">Pacific/Honolulu</option>
                                     <option value="Pacific/Kiritimati">Pacific/Kiritimati</option>
                                     <option value="Pacific/Kosrae">Pacific/Kosrae</option>
                                     <option value="Pacific/Kwajalein">Pacific/Kwajalein</option>
                                     <option value="Pacific/Majuro">Pacific/Majuro</option>
                                     <option value="Pacific/Marquesas">Pacific/Marquesas</option>
                                     <option value="Pacific/Midway">Pacific/Midway</option>
                                     <option value="Pacific/Nauru">Pacific/Nauru</option>
                                     <option value="Pacific/Niue">Pacific/Niue</option>
                                     <option value="Pacific/Norfolk">Pacific/Norfolk</option>
                                     <option value="Pacific/Noumea">Pacific/Noumea</option>
                                     <option value="Pacific/Pago_Pago">Pacific/Pago_Pago</option>
                                     <option value="Pacific/Palau">Pacific/Palau</option>
                                     <option value="Pacific/Pitcairn">Pacific/Pitcairn</option>
                                     <option value="Pacific/Pohnpei">Pacific/Pohnpei</option>
                                     <option value="Pacific/Port_Moresby">Pacific/Port_Moresby</option>
                                     <option value="Pacific/Rarotonga">Pacific/Rarotonga</option>
                                     <option value="Pacific/Saipan">Pacific/Saipan</option>
                                     <option value="Pacific/Tahiti">Pacific/Tahiti</option>
                                     <option value="Pacific/Tarawa">Pacific/Tarawa</option>
                                     <option value="Pacific/Tongatapu">Pacific/Tongatapu</option>
                                     <option value="Pacific/Wake">Pacific/Wake</option>
                                     <option value="Pacific/Wallis">Pacific/Wallis</option>
                                     <option value="UTC">UTC</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="timezone" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <!--<div class="col-md-4">
                               <div class="form-group">
                                   <label for="reg_ver">Registration Verification</label>                            <div class="controls">  <select name="reg_ver" class="tip form-control" required="required" id="reg_ver" style="width:100%;">
                               <option value="0" selected="selected">No</option>
                               <option value="1">Yes</option>
                               </select>
                               </div>
                               </div>
                               </div>
                               <div class="col-md-4">
                               <div class="form-group">
                                   <label for="allow_reg">Allow Registration</label>                            <div class="controls">  <select name="allow_reg" class="tip form-control" required="required" id="allow_reg" style="width:100%;">
                               <option value="0" selected="selected">No</option>
                               <option value="1">Yes</option>
                               </select>
                                   </div>
                               </div>
                               </div>
                               <div class="col-md-4">
                               <div class="form-group">
                                   <label for="reg_notification">Registration Notification</label>                            <div class="controls">  <select name="reg_notification" class="tip form-control" required="required" id="reg_notification" style="width:100%;">
                               <option value="0" selected="selected">No</option>
                               <option value="1">Yes</option>
                               </select>
                                   </div>
                               </div>
                               </div>-->
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="restrict_calendar">Calender *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_restrict_calendar" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-13">Shared</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen13" class="select2-offscreen">Calender</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-13" id="s2id_autogen13">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen13_search" class="select2-offscreen">Calender</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-13" id="s2id_autogen13_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-13">   </ul>
                                        </div>
                                     </div>
                                     <select name="restrict_calendar" class="form-control tip" required="required" id="restrict_calendar" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Calender" data-bv-field="restrict_calendar">
                                        <option value="1">Private</option>
                                        <option value="0" selected="selected">Shared</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="restrict_calendar" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="warehouse">Default Warehouse *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_warehouse" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-14">Eurasia Supplies (2)</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen14" class="select2-offscreen">Default Warehouse</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-14" id="s2id_autogen14">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen14_search" class="select2-offscreen">Default Warehouse</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-14" id="s2id_autogen14_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-14">   </ul>
                                        </div>
                                     </div>
                                     <select name="warehouse" class="form-control tip" id="warehouse" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Default Warehouse" data-bv-field="warehouse">
                                        <option value="6">Azan Wholesale (1)</option>
                                        <option value="7" selected="selected">Eurasia Supplies (2)</option>
                                        <option value="8">Shop Eurasia Supplies (3)</option>
                                        <option value="9">Eurasia SKS Shop (4)</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="warehouse" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="biller">Default Biller *</label>                            
                                  <div class="select2-container form-control input-tip select" id="s2id_biller" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-15">Rasel Mahmud- ES</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen15" class="select2-offscreen">Default Biller</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-15" id="s2id_autogen15">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen15_search" class="select2-offscreen">Default Biller</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-15" id="s2id_autogen15_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-15">   </ul>
                                     </div>
                                  </div>
                                  <select name="biller" id="biller" data-placeholder="Select Biller" required="required" class="form-control input-tip select" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Default Biller" data-bv-field="biller">
                                     <option value=""></option>
                                     <option value="24">Rasel Mahmud- Azan</option>
                                     <option value="142" selected="selected">Rasel Mahmud- ES</option>
                                     <option value="143">Nazmul Hasan- Azan</option>
                                     <option value="144">Bristy - ES</option>
                                     <option value="145">Nazmul Hasan- ES</option>
                                     <option value="146">Jehad - ES</option>
                                     <option value="149">Bristy- Azan</option>
                                     <option value="333">Eshrafil ES</option>
                                     <option value="577">Rubina- ES</option>
                                     <option value="592">Kanta - ES</option>
                                     <option value="739">Euraisa Supplies</option>
                                     <option value="742">Zakir- ES</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="biller" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="pdf_lib">PDF Library *</label>                                                        
                                  <div class="select2-container form-control tip" id="s2id_pdf_lib" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-16">Dompdf</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen16" class="select2-offscreen">PDF Library</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-16" id="s2id_autogen16">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen16_search" class="select2-offscreen">PDF Library</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-16" id="s2id_autogen16_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-16">   </ul>
                                     </div>
                                  </div>
                                  <select name="pdf_lib" class="form-control tip" id="pdf_lib" required="required" tabindex="-1" title="" style="display: none;" data-original-title="PDF Library" data-bv-field="pdf_lib">
                                     <option value="mpdf">mPDF</option>
                                     <option value="dompdf" selected="selected">Dompdf</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="pdf_lib" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="apis">APIs Feature *</label>                            
                                  <div class="select2-container form-control tip" id="s2id_apis" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-17">Disable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen17" class="select2-offscreen">APIs Feature</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-17" id="s2id_autogen17">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen17_search" class="select2-offscreen">APIs Feature</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-17" id="s2id_autogen17_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-17">   </ul>
                                     </div>
                                  </div>
                                  <select name="apis" class="form-control tip" id="apis" required="required" tabindex="-1" title="" style="display: none;" data-original-title="APIs Feature" data-bv-field="apis">
                                     <option value="0" selected="selected">Disable</option>
                                     <option value="1">Enable</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="apis" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="code_slig">Use code for slug *</label>                            
                                  <div class="select2-container form-control tip" id="s2id_code_slig" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-18">Disable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen18" class="select2-offscreen">Use code for slug</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-18" id="s2id_autogen18">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen18_search" class="select2-offscreen">Use code for slug</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-18" id="s2id_autogen18_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-18">   </ul>
                                     </div>
                                  </div>
                                  <select name="use_code_for_slug" class="form-control tip" id="code_slig" required="required" tabindex="-1" title="" style="display: none;" data-original-title="Use code for slug" data-bv-field="use_code_for_slug">
                                     <option value="0" selected="selected">Disable</option>
                                     <option value="1">Enable</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="use_code_for_slug" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                         </fieldset>
                         <fieldset class="scheduler-border">
                            <legend class="scheduler-border">Products</legend>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="tax_rate">Product Tax *</label>                                
                                  <div class="select2-container form-control tip" id="s2id_tax_rate" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-19">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen19" class="select2-offscreen">Product Tax</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-19" id="s2id_autogen19">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen19_search" class="select2-offscreen">Product Tax</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-19" id="s2id_autogen19_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-19">   </ul>
                                     </div>
                                  </div>
                                  <select name="tax_rate" class="form-control tip" id="tax_rate" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Product Tax" data-bv-field="tax_rate">
                                     <option value="0">Disable</option>
                                     <option value="1" selected="selected">Enable</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="tax_rate" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="racks">Racks *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_racks" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-20">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen20" class="select2-offscreen">Racks</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-20" id="s2id_autogen20">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen20_search" class="select2-offscreen">Racks</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-20" id="s2id_autogen20_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-20">   </ul>
                                        </div>
                                     </div>
                                     <select name="racks" id="racks" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Racks" data-bv-field="racks">
                                        <option value="0">Disable</option>
                                        <option value="1" selected="selected">Enable</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="racks" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="attributes">Product Variants *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_attributes" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-21">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen21" class="select2-offscreen">Product Variants</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-21" id="s2id_autogen21">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen21_search" class="select2-offscreen">Product Variants</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-21" id="s2id_autogen21_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-21">   </ul>
                                        </div>
                                     </div>
                                     <select name="attributes" id="attributes" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Product Variants" data-bv-field="attributes">
                                        <option value="0">Disable</option>
                                        <option value="1" selected="selected">Enable</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="attributes" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="product_expiry">Product Expiry *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_product_expiry" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-22">Disable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen22" class="select2-offscreen">Product Expiry</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-22" id="s2id_autogen22">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen22_search" class="select2-offscreen">Product Expiry</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-22" id="s2id_autogen22_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-22">   </ul>
                                        </div>
                                     </div>
                                     <select name="product_expiry" id="product_expiry" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Product Expiry" data-bv-field="product_expiry">
                                        <option value="0" selected="selected">Disable</option>
                                        <option value="1">Enable</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="product_expiry" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="remove_expired">Remove expired products from stock *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_remove_expired" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-23">No, I will remove manually</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen23" class="select2-offscreen">Remove expired products from stock</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-23" id="s2id_autogen23">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen23_search" class="select2-offscreen">Remove expired products from stock</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-23" id="s2id_autogen23_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-23">   </ul>
                                        </div>
                                     </div>
                                     <select name="remove_expired" id="remove_expired" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Remove expired products from stock" data-bv-field="remove_expired">
                                        <option value="0" selected="selected">No, I will remove manually</option>
                                        <option value="1">Yes, remove from stock automatically</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="remove_expired" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="image_size">Image Size (Width :
                                  Height) *</label>
                                  <div class="row">
                                     <div class="col-xs-6">
                                        <input type="text" name="iwidth" value="2000" class="form-control tip" id="iwidth" placeholder="image width" required="required" data-original-title="" title="" data-bv-field="iwidth">
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="iwidth" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                     <div class="col-xs-6">
                                        <input type="text" name="iheight" value="2000" class="form-control tip" id="iheight" placeholder="image height" required="required" data-original-title="" title="" data-bv-field="iheight">
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="iheight" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="clearfix"></div>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="thumbnail_size">Thumbnail Size                                    (Width : Height) *</label>
                                  <div class="row">
                                     <div class="col-xs-6">
                                        <input type="text" name="twidth" value="2000" class="form-control tip" id="twidth" placeholder="thumbnail width" required="required" data-original-title="" title="" data-bv-field="twidth">
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="twidth" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                     <div class="col-xs-6">
                                        <input type="text" name="theight" value="2000" class="form-control tip" id="theight" placeholder="thumbnail height" required="required" data-original-title="" title="" data-bv-field="theight">
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="theight" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="clearfix"></div>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="watermark">Watermark *</label>                                
                                  <div class="select2-container tip form-control" id="s2id_watermark" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-24">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen24" class="select2-offscreen">Watermark</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-24" id="s2id_autogen24">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen24_search" class="select2-offscreen">Watermark</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-24" id="s2id_autogen24_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-24">   </ul>
                                     </div>
                                  </div>
                                  <select name="watermark" class="tip form-control" required="required" id="watermark" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Watermark" data-bv-field="watermark">
                                     <option value="0" selected="selected">No</option>
                                     <option value="1">Yes</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="watermark" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="display_all_products">Display warehouse products *</label>                                
                                  <div class="select2-container tip form-control" id="s2id_display_all_products" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-25">Hide with 0 quantity</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen25" class="select2-offscreen">Display warehouse products</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-25" id="s2id_autogen25">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen25_search" class="select2-offscreen">Display warehouse products</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-25" id="s2id_autogen25_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-25">   </ul>
                                     </div>
                                  </div>
                                  <select name="display_all_products" class="tip form-control" required="required" id="display_all_products" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Display warehouse products" data-bv-field="display_all_products">
                                     <option value="0" selected="selected">Hide with 0 quantity</option>
                                     <option value="1">Show all even with 0 quantity</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="display_all_products" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="barcode_separator">Barcode separator *</label>                                
                                  <div class="select2-container tip form-control" id="s2id_barcode_separator" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-26">Dash ( - )</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen26" class="select2-offscreen">Barcode separator</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-26" id="s2id_autogen26">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen26_search" class="select2-offscreen">Barcode separator</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-26" id="s2id_autogen26_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-26">   </ul>
                                     </div>
                                  </div>
                                  <select name="barcode_separator" class="tip form-control" required="required" id="barcode_separator" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Barcode separator" data-bv-field="barcode_separator">
                                     <option value="-" selected="selected">Dash ( - )</option>
                                     <option value=".">Dot ( . )</option>
                                     <option value="~">Tilde ( ~ )</option>
                                     <option value="_">Underscore ( _ )</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="barcode_separator" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="barcode_renderer">Barcode Renderer *</label>                                
                                  <div class="select2-container tip form-control" id="s2id_barcode_renderer" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-27">Image</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen27" class="select2-offscreen">Barcode Renderer</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-27" id="s2id_autogen27">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen27_search" class="select2-offscreen">Barcode Renderer</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-27" id="s2id_autogen27_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-27">   </ul>
                                     </div>
                                  </div>
                                  <select name="barcode_renderer" class="tip form-control" required="required" id="barcode_renderer" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Barcode Renderer" data-bv-field="barcode_renderer">
                                     <option value="1" selected="selected">Image</option>
                                     <option value="0">SVG</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="barcode_renderer" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="update_cost">Update cost with purchase *</label>                                
                                  <div class="select2-container form-control" id="s2id_update_cost">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-28">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen28" class="select2-offscreen">Update cost with purchase</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-28" id="s2id_autogen28">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen28_search" class="select2-offscreen">Update cost with purchase</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-28" id="s2id_autogen28_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-28">   </ul>
                                     </div>
                                  </div>
                                  <select name="update_cost" class="form-control" id="update_cost" required="required" tabindex="-1" title="Update cost with purchase" data-bv-field="update_cost" style="display: none;">
                                     <option value="0" selected="selected">No</option>
                                     <option value="1">Yes</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="update_cost" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                         </fieldset>
                         <fieldset class="scheduler-border">
                            <legend class="scheduler-border">Sales</legend>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="overselling">Over Selling *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_overselling" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-29">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen29" class="select2-offscreen">Over Selling</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-29" id="s2id_autogen29">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen29_search" class="select2-offscreen">Over Selling</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-29" id="s2id_autogen29_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-29">   </ul>
                                        </div>
                                     </div>
                                     <select name="restrict_sale" class="form-control tip" id="overselling" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Over Selling" data-bv-field="restrict_sale">
                                        <option value="1">Yes</option>
                                        <option value="0" selected="selected">No</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="restrict_sale" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="reference_format">Reference Format *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_reference_format" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-30">Sequence Number</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen30" class="select2-offscreen">Reference Format</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-30" id="s2id_autogen30">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen30_search" class="select2-offscreen">Reference Format</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-30" id="s2id_autogen30_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-30">   </ul>
                                        </div>
                                     </div>
                                     <select name="reference_format" class="form-control tip" required="required" id="reference_format" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Reference Format" data-bv-field="reference_format">
                                        <option value="1">YEAR/Sequence Number (SL/2014/001)</option>
                                        <option value="2">YEAR/MONTH/Sequence Number (SL/2014/08/001)</option>
                                        <option value="3" selected="selected">Sequence Number</option>
                                        <option value="4">Random Number</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="reference_format" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="tax_rate2">Order Tax *</label>                                
                                  <div class="select2-container form-control tip" id="s2id_tax_rate2" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-31">No Tax</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen31" class="select2-offscreen">Order Tax</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-31" id="s2id_autogen31">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen31_search" class="select2-offscreen">Order Tax</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-31" id="s2id_autogen31_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-31">   </ul>
                                     </div>
                                  </div>
                                  <select name="tax_rate2" id="tax_rate2" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Order Tax" data-bv-field="tax_rate2">
                                     <option value="0">Disable</option>
                                     <option value="1" selected="selected">No Tax</option>
                                     <option value="2">VAT @10%</option>
                                     <option value="3">GST @6%</option>
                                     <option value="4">VAT @20%</option>
                                     <option value="5">VAT@2</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="tax_rate2" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="product_discount">Product Level Discount *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_product_discount" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-32">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen32" class="select2-offscreen">Product Level Discount</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-32" id="s2id_autogen32">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen32_search" class="select2-offscreen">Product Level Discount</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-32" id="s2id_autogen32_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-32">   </ul>
                                        </div>
                                     </div>
                                     <select name="product_discount" id="product_discount" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Product Level Discount" data-bv-field="product_discount">
                                        <option value="0">Disable</option>
                                        <option value="1" selected="selected">Enable</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="product_discount" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="product_serial">Product Serial *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_product_serial" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-33">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen33" class="select2-offscreen">Product Serial</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-33" id="s2id_autogen33">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen33_search" class="select2-offscreen">Product Serial</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-33" id="s2id_autogen33_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-33">   </ul>
                                        </div>
                                     </div>
                                     <select name="product_serial" id="product_serial" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Product Serial" data-bv-field="product_serial">
                                        <option value="0">Disable</option>
                                        <option value="1" selected="selected">Enable</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="product_serial" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="detect_barcode">Auto Detect Barcode *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_detect_barcode" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-34">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen34" class="select2-offscreen">Auto Detect Barcode</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-34" id="s2id_autogen34">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen34_search" class="select2-offscreen">Auto Detect Barcode</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-34" id="s2id_autogen34_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-34">   </ul>
                                        </div>
                                     </div>
                                     <select name="detect_barcode" id="detect_barcode" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Auto Detect Barcode" data-bv-field="detect_barcode">
                                        <option value="0">Disable</option>
                                        <option value="1" selected="selected">Enable</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="detect_barcode" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="bc_fix">Products count to fix barcode input *</label>
                                  <input type="text" name="bc_fix" value="4" class="form-control tip" required="required" id="bc_fix" data-original-title="" title="" data-bv-field="bc_fix">
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="bc_fix" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="item_addition">Cart Item Addition Method *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_item_addition" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-35">Add New Item to cart</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen35" class="select2-offscreen">Cart Item Addition Method</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-35" id="s2id_autogen35">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen35_search" class="select2-offscreen">Cart Item Addition Method</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-35" id="s2id_autogen35_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-35">   </ul>
                                        </div>
                                     </div>
                                     <select name="item_addition" id="item_addition" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Cart Item Addition Method" data-bv-field="item_addition">
                                        <option value="0" selected="selected">Add New Item to cart</option>
                                        <option value="1">Increase item quantity, if it already exists in cart</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="item_addition" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="set_focus">Default Order Page Focus *</label>                                
                                  <div class="select2-container form-control input-tip select" id="s2id_set_focus" style="width:100%;" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-36">Add item input</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen36" class="select2-offscreen">Default Order Page Focus</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-36" id="s2id_autogen36">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen36_search" class="select2-offscreen">Default Order Page Focus</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-36" id="s2id_autogen36_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-36">   </ul>
                                     </div>
                                  </div>
                                  <select name="set_focus" id="set_focus" data-placeholder="Select Default Order Page Focus" required="required" class="form-control input-tip select" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Default Order Page Focus" data-bv-field="set_focus">
                                     <option value="0" selected="selected">Add item input</option>
                                     <option value="1">Quantity input for last order item</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="set_focus" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="invoice_view">Invoice View *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_invoice_view" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-37">Standard</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen37" class="select2-offscreen">Invoice View</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-37" id="s2id_autogen37">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen37_search" class="select2-offscreen">Invoice View</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-37" id="s2id_autogen37_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-37">   </ul>
                                        </div>
                                     </div>
                                     <select name="invoice_view" class="form-control tip" required="required" id="invoice_view" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Invoice View" data-bv-field="invoice_view">
                                        <option value="1">Tax Invoice</option>
                                        <option value="0" selected="selected">Standard</option>
                                        <option value="2">Indian GST</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="invoice_view" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4" id="states" style="display: none;">
                               <div class="form-group">
                                  <label class="control-label" for="state">Business State *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_state" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-38">Andaman &amp; Nicobar</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen38" class="select2-offscreen">Business State</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-38" id="s2id_autogen38">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen38_search" class="select2-offscreen">Business State</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-38" id="s2id_autogen38_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-38">   </ul>
                                        </div>
                                     </div>
                                     <select name="state" class="form-control tip" required="required" id="state" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Business State" data-bv-field="state">
                                        <option value="AN" selected="selected">Andaman &amp; Nicobar</option>
                                        <option value="AP">Andhra Pradesh</option>
                                        <option value="AR">Arunachal Pradesh</option>
                                        <option value="AS">Assam</option>
                                        <option value="BR">Bihar</option>
                                        <option value="CH">Chandigarh</option>
                                        <option value="CT">Chhattisgarh</option>
                                        <option value="DN">Dadra and Nagar Haveli</option>
                                        <option value="DD">Daman &amp; Diu</option>
                                        <option value="DL">Delhi</option>
                                        <option value="GA">Goa</option>
                                        <option value="GJ">Gujarat</option>
                                        <option value="HR">Haryana</option>
                                        <option value="HP">Himachal Pradesh</option>
                                        <option value="JK">Jammu &amp; Kashmir</option>
                                        <option value="JH">Jharkhand</option>
                                        <option value="KA">Karnataka</option>
                                        <option value="KL">Kerala</option>
                                        <option value="LD">Lakshadweep</option>
                                        <option value="MP">Madhya Pradesh</option>
                                        <option value="MH">Maharashtra</option>
                                        <option value="MN">Manipur</option>
                                        <option value="ML">Meghalaya</option>
                                        <option value="MZ">Mizoram</option>
                                        <option value="NL">Nagaland</option>
                                        <option value="OR">Odisha</option>
                                        <option value="PY">Puducherry</option>
                                        <option value="PB">Punjab</option>
                                        <option value="RJ">Rajasthan</option>
                                        <option value="SK">Sikkim</option>
                                        <option value="TN">Tamil Nadu</option>
                                        <option value="TS">Telangana</option>
                                        <option value="TR">Tripura</option>
                                        <option value="UK">Uttarakhand</option>
                                        <option value="UP">Uttar Pradesh</option>
                                        <option value="WB">West Bengal</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="state" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                         </fieldset>
                         <fieldset class="scheduler-border">
                            <legend class="scheduler-border">Prefix</legend>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="sales_prefix">Sales Reference Prefix</label>
                                  <input type="text" name="sales_prefix" value="SALE" class="form-control tip" id="sales_prefix" data-original-title="" title="">
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="return_prefix">Return Sale Prefix</label>
                                  <input type="text" name="return_prefix" value="SR" class="form-control tip" id="return_prefix" data-original-title="" title="">
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="payment_prefix">Payment Reference Prefix</label>
                                  <input type="text" name="payment_prefix" value="IPAY" class="form-control tip" id="payment_prefix" data-original-title="" title="">
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="ppayment_prefix">Purchase Payment Prefix</label>
                                  <input type="text" name="ppayment_prefix" value="POP" class="form-control tip" id="ppayment_prefix" data-original-title="" title="">
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="delivery_prefix">Delivery Reference Prefix</label>
                                  <input type="text" name="delivery_prefix" value="DO" class="form-control tip" id="delivery_prefix" data-original-title="" title="">
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="quote_prefix">Quotation Reference Prefix</label>
                                  <input type="text" name="quote_prefix" value="QUOTE" class="form-control tip" id="quote_prefix" data-original-title="" title="">
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="purchase_prefix">Purchase Reference Prefix</label>
                                  <input type="text" name="purchase_prefix" value="PO" class="form-control tip" id="purchase_prefix" data-original-title="" title="">
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="returnp_prefix">Return Purchase Prefix</label>
                                  <input type="text" name="returnp_prefix" value="PR" class="form-control tip" id="returnp_prefix" data-original-title="" title="">
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="transfer_prefix">Transfer Reference Prefix</label>
                                  <input type="text" name="transfer_prefix" value="TR" class="form-control tip" id="transfer_prefix" data-original-title="" title="">
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="expense_prefix">Expense Prefix</label>                                <input type="text" name="expense_prefix" value="" class="form-control tip" id="expense_prefix" data-original-title="" title="">
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="qa_prefix">Quantity Adjustment Prefix</label>                                <input type="text" name="qa_prefix" value="" class="form-control tip" id="qa_prefix" data-original-title="" title="">
                               </div>
                            </div>
                         </fieldset>
                         <fieldset class="scheduler-border">
                            <legend class="scheduler-border">Money and Number Format</legend>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="decimals">Decimals *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_decimals" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-39">2</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen39" class="select2-offscreen">Decimals</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-39" id="s2id_autogen39">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen39_search" class="select2-offscreen">Decimals</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-39" id="s2id_autogen39_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-39">   </ul>
                                        </div>
                                     </div>
                                     <select name="decimals" class="form-control tip" id="decimals" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Decimals" data-bv-field="decimals">
                                        <option value="0">Disable</option>
                                        <option value="1">1</option>
                                        <option value="2" selected="selected">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="decimals" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="qty_decimals">Quantity Decimals *</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_qty_decimals" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-40">2</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen40" class="select2-offscreen">Quantity Decimals</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-40" id="s2id_autogen40">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen40_search" class="select2-offscreen">Quantity Decimals</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-40" id="s2id_autogen40_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-40">   </ul>
                                        </div>
                                     </div>
                                     <select name="qty_decimals" class="form-control tip" id="qty_decimals" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Quantity Decimals" data-bv-field="qty_decimals">
                                        <option value="0">Disable</option>
                                        <option value="1">1</option>
                                        <option value="2" selected="selected">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="qty_decimals" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="sac">South Asian Countries Currency Format *</label>                                
                                  <div class="select2-container form-control tip" id="s2id_sac" data-original-title="" title="">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-41">Disable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen41" class="select2-offscreen">South Asian Countries Currency Format</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-41" id="s2id_autogen41">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen41_search" class="select2-offscreen">South Asian Countries Currency Format</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-41" id="s2id_autogen41_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-41">   </ul>
                                     </div>
                                  </div>
                                  <select name="sac" class="form-control tip" id="sac" required="required" tabindex="-1" title="" style="display: none;" data-original-title="South Asian Countries Currency Format" data-bv-field="sac">
                                     <option value="0" selected="selected">Disable</option>
                                     <option value="1">Enable</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="sac" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="nsac" style="">
                               <div class="col-md-4">
                                  <div class="form-group">
                                     <label class="control-label" for="decimals_sep">Decimals Separator *</label>
                                     <div class="controls">
                                        <div class="select2-container form-control tip" id="s2id_decimals_sep" style="width:100%;" data-original-title="" title="">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-42">Dot ( . )</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen42" class="select2-offscreen">Decimals Separator</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-42" id="s2id_autogen42">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen42_search" class="select2-offscreen">Decimals Separator</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-42" id="s2id_autogen42_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-42">   </ul>
                                           </div>
                                        </div>
                                        <select name="decimals_sep" class="form-control tip" id="decimals_sep" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Decimals Separator" data-bv-field="decimals_sep">
                                           <option value="." selected="selected">Dot ( . )</option>
                                           <option value=",">Comma</option>
                                        </select>
                                     </div>
                                     <small class="help-block" data-bv-validator="notEmpty" data-bv-for="decimals_sep" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                  </div>
                               </div>
                               <div class="col-md-4">
                                  <div class="form-group">
                                     <label class="control-label" for="thousands_sep">Thousands Separator *</label>
                                     <div class="controls">
                                        <div class="select2-container form-control tip" id="s2id_thousands_sep" style="width:100%;" data-original-title="" title="">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-43">Comma</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen43" class="select2-offscreen">Thousands Separator</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-43" id="s2id_autogen43">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen43_search" class="select2-offscreen">Thousands Separator</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-43" id="s2id_autogen43_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-43">   </ul>
                                           </div>
                                        </div>
                                        <select name="thousands_sep" class="form-control tip" id="thousands_sep" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Thousands Separator" data-bv-field="thousands_sep">
                                           <option value=".">Dot ( . )</option>
                                           <option value="," selected="selected">Comma</option>
                                           <option value="0">Space</option>
                                        </select>
                                     </div>
                                     <small class="help-block" data-bv-validator="notEmpty" data-bv-for="thousands_sep" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                  </div>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="display_symbol">Display Currency Symbol *</label>                                                                
                                  <div class="select2-container form-control" id="s2id_display_symbol" style="width:100%;">
                                     <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-44">Disable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen44" class="select2-offscreen">Display Currency Symbol</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-44" id="s2id_autogen44">
                                     <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search">       <label for="s2id_autogen44_search" class="select2-offscreen">Display Currency Symbol</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-44" id="s2id_autogen44_search" placeholder="">   </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-44">   </ul>
                                     </div>
                                  </div>
                                  <select name="display_symbol" class="form-control" id="display_symbol" style="width: 100%; display: none;" required="required" tabindex="-1" title="Display Currency Symbol" data-bv-field="display_symbol">
                                     <option value="0" selected="selected">Disable</option>
                                     <option value="1">Before</option>
                                     <option value="2">After</option>
                                  </select>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="display_symbol" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label for="symbol">Currency Symbol</label>                                <input type="text" name="symbol" value="" class="form-control" id="symbol" style="width:100%;">
                               </div>
                            </div>
                         </fieldset>
                         <fieldset class="scheduler-border">
                            <legend class="scheduler-border">Weighing Scale Barcode</legend>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="ws_barcode_type">Barcode contains</label>
                                  <div class="controls">
                                     <div class="select2-container form-control tip" id="s2id_ws_barcode_type" style="width:100%;" data-original-title="" title="">
                                        <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-45">Weight/Quantity</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen45" class="select2-offscreen">Barcode contains</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-45" id="s2id_autogen45">
                                        <div class="select2-drop select2-display-none select2-with-searchbox">
                                           <div class="select2-search">       <label for="s2id_autogen45_search" class="select2-offscreen">Barcode contains</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-45" id="s2id_autogen45_search" placeholder="">   </div>
                                           <ul class="select2-results" role="listbox" id="select2-results-45">   </ul>
                                        </div>
                                     </div>
                                     <select name="ws_barcode_type" class="form-control tip" id="ws_barcode_type" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Barcode contains">
                                        <option value="weight" selected="selected">Weight/Quantity</option>
                                        <option value="price">Price</option>
                                     </select>
                                  </div>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="ws_barcode_chars">Barcode total characters</label>
                                  <div class="controls"> <input type="text" name="ws_barcode_chars" value="0" class="form-control tip" id="ws_barcode_chars" style="width:100%;" data-original-title="" title="">
                                  </div>
                               </div>
                            </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="flag_chars">Flag Characters</label>
                                  <div class="controls"> <input type="text" name="flag_chars" value="0" class="form-control tip" id="flag_chars" style="width:100%;" data-original-title="" title="">
                                  </div>
                               </div>
                            </div>
                            <div class="col-md-6">
                               <div class="form-group">
                                  <label class="control-label" for="item_code_start">Item Code Starting Position</label>
                                  <div class="controls"> <input type="text" name="item_code_start" value="0" class="form-control tip" id="item_code_start" style="width:100%;" data-original-title="" title="">
                                  </div>
                               </div>
                            </div>
                            <div class="col-md-6">
                               <div class="form-group">
                                  <label class="control-label" for="item_code_chars">Number of characters in Item Code</label>
                                  <div class="controls"> <input type="text" name="item_code_chars" value="0" class="form-control tip" id="item_code_chars" style="width:100%;" data-original-title="" title="">
                                  </div>
                               </div>
                            </div>
                            <div id="ws_price" style="display: none;">
                               <div class="col-md-4">
                                  <div class="form-group">
                                     <label class="control-label" for="price_start">Price Starting Position</label>
                                     <div class="controls"> <input type="text" name="price_start" value="0" class="form-control tip" id="price_start" style="width:100%;" data-original-title="" title="">
                                     </div>
                                  </div>
                               </div>
                               <div class="col-md-4">
                                  <div class="form-group">
                                     <label class="control-label" for="price_chars">Number of characters in Price</label>
                                     <div class="controls"> <input type="text" name="price_chars" value="0" class="form-control tip" id="price_chars" style="width:100%;" data-original-title="" title="">
                                     </div>
                                  </div>
                               </div>
                               <div class="col-md-4">
                                  <div class="form-group">
                                     <label class="control-label" for="price_divide_by">Price divide by</label>
                                     <div class="controls"> <input type="text" name="price_divide_by" value="0" class="form-control tip" id="price_divide_by" style="width:100%;" data-original-title="" title="">
                                     </div>
                                  </div>
                               </div>
                            </div>
                            <div id="ws_weight">
                               <div class="col-md-4">
                                  <div class="form-group">
                                     <label class="control-label" for="weight_start">Weight Starting Position</label>
                                     <div class="controls"> <input type="text" name="weight_start" value="0" class="form-control tip" id="weight_start" style="width:100%;" data-original-title="" title="">
                                     </div>
                                  </div>
                               </div>
                               <div class="col-md-4">
                                  <div class="form-group">
                                     <label class="control-label" for="weight_chars">Number of characters in Weight</label>
                                     <div class="controls"> <input type="text" name="weight_chars" value="0" class="form-control tip" id="weight_chars" style="width:100%;" data-original-title="" title="">
                                     </div>
                                  </div>
                               </div>
                               <div class="col-md-4">
                                  <div class="form-group">
                                     <label class="control-label" for="weight_divide_by">Weight divide by</label>
                                     <div class="controls"> <input type="text" name="weight_divide_by" value="0" class="form-control tip" id="weight_divide_by" style="width:100%;" data-original-title="" title="">
                                     </div>
                                  </div>
                               </div>
                            </div>
                         </fieldset>
                         <fieldset class="scheduler-border">
                            <legend class="scheduler-border">Email</legend>
                            <div class="col-md-4">
                               <div class="form-group">
                                  <label class="control-label" for="protocol">Email Protocol *</label>
                                  <div class="controls">
                                     <select name="protocol" class="form-control tip skip" id="protocol" style="width:100%;" required="required" data-original-title="" title="" data-bv-field="protocol">
                                        <option value="mail" selected="selected">PHP Mail Function</option>
                                        <option value="sendmail">Send Mail</option>
                                        <option value="smtp">SMTP</option>
                                     </select>
                                  </div>
                                  <small class="help-block" data-bv-validator="notEmpty" data-bv-for="protocol" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                               </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="row" id="sendmail_config" style="display: none;">
                               <div class="col-md-12">
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="mailpath">Mail Path</label>
                                        <input type="text" name="mailpath" value="/usr/sbin/sendmail" class="form-control tip" id="mailpath" data-original-title="" title="">
                                     </div>
                                  </div>
                               </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="row" id="smtp_config" style="display: none;">
                               <div class="col-md-12">
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="smtp_host">SMTP Host</label>
                                        <input type="text" name="smtp_host" value="pop.gmail.com" class="form-control tip" id="smtp_host" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="smtp_user">SMTP User</label>
                                        <input type="text" name="smtp_user" value="contact@sma.tecdiary.org" class="form-control tip" id="smtp_user" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="smtp_pass">SMTP Password</label>
                                        <input type="password" name="smtp_pass" value="jEFTM4T63AiQ9dsidxhPKt9CIg4HQjCN58n/RW9vmdC/UDXCzRLR469ziZ0jjpFlbOg43LyoSmpJLBkcAHh0Yw==" class="form-control tip" id="smtp_pass" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="smtp_port">SMTP Port</label>
                                        <input type="text" name="smtp_port" value="25" class="form-control tip" id="smtp_port" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="smtp_crypto">SMTP Crypto</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_smtp_crypto" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-46">None</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen46" class="select2-offscreen">SMTP Crypto</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-46" id="s2id_autogen46">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen46_search" class="select2-offscreen">SMTP Crypto</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-46" id="s2id_autogen46_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-46">   </ul>
                                              </div>
                                           </div>
                                           <select name="smtp_crypto" class="form-control tip" id="smtp_crypto" tabindex="-1" title="" style="display: none;" data-original-title="SMTP Crypto">
                                              <option value="" selected="selected">None</option>
                                              <option value="tls">TLS</option>
                                              <option value="ssl">SSL</option>
                                           </select>
                                        </div>
                                     </div>
                                  </div>
                               </div>
                            </div>
                         </fieldset>
                         <fieldset class="scheduler-border">
                            <legend class="scheduler-border">Award Points</legend>
                            <div class="col-md-12">
                               <div class="form-group">
                                  <label class="control-label">Customer Award Points</label>
                                  <div class="row">
                                     <div class="col-sm-4 col-xs-6">
                                        Each <i class="fa fa-arrow-down"></i> spent is equal to<br>
                                        <input type="text" name="each_spent" value="" class="form-control">
                                     </div>
                                     <div class="col-sm-1 col-xs-1 text-center"><i class="fa fa-arrow-right"></i>
                                     </div>
                                     <div class="col-sm-4 col-xs-5">
                                        Award Points<br>
                                        <input type="text" name="ca_point" value="" class="form-control">
                                     </div>
                                  </div>
                               </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-group">
                                  <label class="control-label">Staff Award Points</label>
                                  <div class="row">
                                     <div class="col-sm-4 col-xs-6">
                                        Each <i class="fa fa-arrow-down"></i> in sale is equal to<br>
                                        <input type="text" name="each_sale" value="" class="form-control">
                                     </div>
                                     <div class="col-sm-1 col-xs-1 text-center"><i class="fa fa-arrow-right"></i>
                                     </div>
                                     <div class="col-sm-4 col-xs-5">
                                        Award Points<br>
                                        <input type="text" name="sa_point" value="" class="form-control">
                                     </div>
                                  </div>
                               </div>
                            </div>
                         </fieldset>
                      </div>
                   </div>
                   <div class="cleafix"></div>
                   <div class="form-group">
                      <div class="controls">
                         <input type="submit" name="update_settings" value="Update Settings" class="btn btn-primary btn-lg">
                      </div>
                   </div>
                </form>
             </div>
          </div>
          <div class="alert alert-info" role="alert">
             <p>
                <a class="btn btn-primary btn-xs pull-right" target="_blank" href="http://localhost/azanwholesale/admin/cron/run">Run cron job now</a>
             </p>
             <p><strong>Cron Job</strong> (run at 1:00 AM daily):</p>
             <pre>0 1 * * * wget -qO- http://localhost/azanwholesale/admin/cron/run &gt;/dev/null 2&gt;&amp;1</pre>
             OR
             <pre>0 1 * * * C:\php\php E:\laragon\www\azanwholesale\ admin/cron run &gt;/dev/null 2&gt;&amp;1</pre>
             For CLI: <code>schedule path/to/php path/to/index.php controller method</code>
             <p></p>
          </div>
       </div>
    </div>
    <script>
       $(document).ready(function() {
           $('#invoice_view').change(function(e) {
               if ($(this).val() == 2) {
                   $('#states').show();
               } else {
                   $('#states').hide();
               }
           });
           if ($('#invoice_view').val() == 2) {
               $('#states').show();
           } else {
               $('#states').hide();
           }
           $('#ws_barcode_type').change(function(e) {
               if ($(this).val() == 'price') {
                   $('#ws_price').show();
                   $('#ws_weight').hide();
               } else {
                   $('#ws_weight').show();
                   $('#ws_price').hide();
               }
           });
           if ($('#ws_barcode_type').val() == 'price') {
               $('#ws_price').show();
               $('#ws_weight').hide();
           } else {
               $('#ws_weight').show();
               $('#ws_price').hide();
           }
       });
    </script>
    <div class="clearfix"></div>
 </div>
@endsection