<?php

return [

    // All the sections for the settings page

    'app' => [
        'title' => 'Admin Settings',
        'descriptions' => 'Application general settings.', // (optional)
        'icon' => 'fa fa-cog', // (optional)

        'elements' => [
            [
                'name' => 'app_name', // unique key for setting
                'type' => 'text', // type of input can be text, number, textarea, select, boolean, checkbox etc.
                'field' => 'input', // label for input
                'data' => 'string', // data type, string, int, boolean
                'label' => 'App Name', // label for input
                // optional properties
                'placeholder' => 'Application Name', // placeholder for input
                'class' => 'form-control', // override global input_class
                'style' => '', // any inline styles
                'rules' => 'required|min:2|max:20', // validation rules for this input
                'value' => 'Flexi-Buy', // any default value
                'hint' => 'You can set the app name here' // help block text for input
            ],
            [
                'name' => 'logo',
                'type' => 'image',
                'data' => 'file', // data type, string, int, boolean
                'label' => 'Upload logo',
                'value'=>'',
                'hint' => 'Must be an image and cropped in desired size',
                'rules' => 'required|string|max:500',
                'disk' => 'public', // which disk you want to upload
                'path' => 'app', // path on the disk,
            ],
            [
                'name' => 'photo',
                'type' => 'image',
                'data' => 'file', // data type, string, int, boolean
                'label' => 'Upload photo',
                'value'=>'storage/photos/1/logo.jpg',
                'hint' => 'Must be an image and cropped in desired size',
                'rules' => 'required|string|max:500',
                'disk' => 'public', // which disk you want to upload
                'path' => 'photos', // path on the disk,
            ],
            [
                'type' => 'textarea',
                'name' => 'description',
                'label' => 'Description',
                'rows' => 4,
                'cols' => 10,
                'value'=>'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. sed ut perspiciatis unde sunt in culpa qui officia deserunt mollit anim id est laborum. sed ut perspiciatis unde omnis iste natus error sit voluptatem Excepteu

                            sunt in culpa qui officia deserunt mollit anim id est laborum. sed ut perspiciatis Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. sed ut perspi deserunt mollit anim id est laborum. sed ut perspi.',
                'rules' => 'required|string'
            ],
            [
                'type' => 'textarea',
                'name' => 'short_des',
                'label' => 'Short description',
                'rows' => 4,
                'cols' => 10,
                'value'=>'Praesent dapibus, neque id cursus ucibus, tortor neque egestas augue, magna eros eu erat. Aliquam erat volutpat. Nam dui mi, tincidunt quis, accumsan porttitor, facilisis luctus, metus.',
                'rules' => 'required|string',
                'class'=>'quote'
            ],
            [
                'name' => 'address', // unique key for setting
                'type' => 'text', // type of input can be text, number, textarea, select, boolean, checkbox etc.
                'field' => 'input', // label for input
                'data' => 'string', // data type, string, int, boolean
                'label' => 'Address', // label for input
                // optional properties
                'class' => 'form-control', // override global input_class
                'rules' => 'required|min:2|max:100', // validation rules for this input
                'value' => 'NO. 342 - London Oxford Street, 012 United Kingdom', // any default value
                'hint' => 'You can set the app name here' // help block text for input
            ],
            [
                'name' => 'email', // unique key for setting
                'type' => 'email', // type of input can be text, number, textarea, select, boolean, checkbox etc.
                'field' => 'input', // label for input
                'data' => 'email', // data type, string, int, boolean
                'label' => 'Email', // label for input
                // optional properties
                'rules' => 'required|min:2|max:20', // validation rules for this input
                'value' => 'gamal333re@gmail.com', // any default value
                'hint' => 'You can set the app name here' // help block text for input
            ],
//            // number
            [
                'name' => 'phone',
                'type' => 'number',
                'field' => 'input', // label for input
                'label' => 'Phone Number',
                // optional fields
                'data' => 'int',
                'min' => 9,
//                'max' => 100,
                'maxLength' => 14,
                'value'=>'967773637912',
                'rules' => 'required|min:9|max:14',
                'style' => 'color:red',
                'hint' => 'You can set the number of users allowed to be added.'
            ],
            // as radio inputs
//            [
//                'name' => 'maintenance_mode',
//                'type' => 'boolean',
//                'label' => 'Maintenance',
//                'value' => false,
//                'class' => 'w-auto',
//                // optional fields
//                'true_value' => 'on',
//                'false_value' => 'off',
//            ],
//            [
//                'type' => 'checkbox',
//                'label' => 'Try Guessing user locals',
//                'name' => 'guess_local',
//                'value' => '1',
//            ],
//            [
//                'type' => 'checkbox_group',
//                'label' => 'Days to run scheduler',
//                'name' => 'scheduler_days',
//                'data' => 'array', // required
//                'options' => [
//                    'Sunday', 'Monday', 'Tuesday'
//                ]
//            ],
        ]
    ],

    'whatsapp' => [
        'title' => 'WhatsApp Settings',
        'descriptions' => 'whatsapp settings.', // (optional)
        'icon' => 'fa fa-whatsapp', // (optional)

        'elements' => [
            [
                'name' => 'whatsapp_phone_number_id',
                'type' => 'number',
                'data' => 'int', // data type, string, int, boolean
                'label' => 'Phone Number ID',
                'value'=>env('WHATSAPP_FROM_PHONE_NUMBER_ID'),
                'hint' => 'get the number from whatsapp api after register your number',
                'rules' => 'min:9',
            ],
            [
                'name' => 'whatsapp_business_account_id',
                'type' => 'number',
                'data' => 'int', // data type, string, int, boolean
                'label' => 'Whatsapp Business Account Id',
                'value'=>env('WHATSAPP_BUSINESS_ACCOUNT_ID'),
                'hint' => 'get the number from whatsapp api after register your number',
                'rules' => '',
            ],
            [
                'name' => 'whatsapp_access_token', // unique key for setting
                'type' => 'text', // type of input can be text, number, textarea, select, boolean, checkbox etc.
                'data' => 'string', // data type, string, int, boolean
                'label' => 'Access Token', // label for input
                // optional properties
                'placeholder' => 'Enter Access Token', // placeholder for input
                'class' => 'form-control', // override global input_class
                'rules' => 'string', // validation rules for this input
                'value' => env('WHATSAPP_TOKEN'), // any default value
                'hint' => 'get the access token from api whatsapp' // help block text for input
            ],

        ]
    ],

];
