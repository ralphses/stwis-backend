<?php

namespace App\Utils;

use Illuminate\Support\Str;
use function Laravel\Prompts\select;

class Utils
{
    public const CATEGORIES = ['accessories', "computer", "phone"];

    // Entity status
    public const STATUS_COMPLETED = "COMPLETED";
    public const STATUS_DELIVERED = "DELIVERED";
    public const STATUS_CREATED = "CREATED";
    public const STATUS_ACTIVE = "ACTIVE";
    public const STATUS_PENDING = "PENDING";
    public const STATUS_CANCELED = "CANCELED";

    // Transaction types
    public const TRANSACTION_TYPE_PURCHASE = "Purchase";
    public const TRANSACTION_TYPE_DEPOSIT = "Deposit";


    //Order Source
    public const ORDER_SOURCE_WEB = "Web";
    public const ORDER_SOURCE_WHATSAPP = "Whatsapp";

    // Payment method
    public const PAYMENT_METHOD_ONLINE_CARD = "Online Card";
    public const PAYMENT_METHOD_ONLINE = "Online";
    public const PAYMENT_METHOD_ONLINE_TRANSFER = "Online Transfer";
    public const PAYMENT_METHOD_BANK_TRANSFER = "Bank Transfer";
    public const PAYMENT_METHOD_ON_DELIVERY = "On Delivery";
    public const PAYMENT_METHOD_WHATSAPP = "WhatsApp";


    //Payment status
    public const PAYMENT_STATUS_PAID = "paid";
    public const PAYMENT_STATUS_UNPAID = "unpaid";

    //User status
    public const USER_STATUS_ACTIVE = 'Active';
    public const USER_STATUS_DELETED = 'Deleted';
    public const USER_STATUS_INACTIVE = 'Inactive';

    // Hero section types
    public const HERO_SECTION_MAJOR = "Major";
    public const HERO_SECTION_MAJOR_ONE = "Major One";
    public const HERO_SECTION_MAJOR_TWO = "Major Two";
    const HERO_SECTION_MAJOR_OTHERS = 'Major Others';
    public const HERO_SECTION_MAJOR_THREE = "Major Three";
    public const HERO_SECTION_MINOR_ONE = "Minor One";
    public const HERO_SECTION_MINOR_TWO = "Minor Two";

    // Hero section default positions
    public const HERO_SECTION_COLOURS = [
        "Blue" => 'bg-11',
        "Green" => 'bg-11-2',
        "Peach" => 'bg-11-3',
    ];
    // Hero section default positions
    public const HERO_SECTION_POSITIONS = [
        1 => self::HERO_SECTION_MAJOR_ONE,
        2 => self::HERO_SECTION_MAJOR_TWO,
        3 => self::HERO_SECTION_MAJOR_THREE,
    ];

    // Hero section default images
    public static function getImage(string $type): ?string
    {
        return match ($type) {
            self::HERO_SECTION_MAJOR_ONE => 'assets/guest/imgs/page/home/banner.png',
            self::HERO_SECTION_MAJOR_TWO => 'assets/guest/imgs/page/home/banner-hero-2.png',
            self::HERO_SECTION_MAJOR_THREE => 'assets/guest/imgs/page/home/banner-hero-3.png',
            self::HERO_SECTION_MINOR_ONE => 'assets/guest/imgs/page/homepage1/banner-small-1.png',
            self::HERO_SECTION_MINOR_TWO => 'assets/guest/imgs/page/homepage1/banner-small-2.png',
            default => null
        };
    }

    public const NIGERIAN_STATES_AND_CAPITAL = [
        "Abia" => [
            "Aba North", "Aba South", "Arochukwu", "Bende", "Ikwuano", "Isiala Ngwa North",
            "Isiala Ngwa South", "Isuikwuato", "Obi Ngwa", "Ohafia", "Osisioma",
            "Ugwunagbo", "Ukwa East", "Ukwa West", "Umuahia North", "Umuahia South", "Umunneochi"
        ],
        "Adamawa" => [
            "Demsa", "Fufore", "Ganye", "Girei", "Gombi", "Guyuk", "Hong", "Jada",
            "Lamurde", "Madagali", "Maiha", "Mayo-Belwa", "Michika", "Mubi North",
            "Mubi South", "Numan", "Shelleng", "Song", "Toungo", "Yola North", "Yola South"
        ],
        "Akwa Ibom" => [
            "Abak", "Eastern Obolo", "Eket", "Esit Eket", "Essien Udim", "Etim Ekpo",
            "Etinan", "Ibeno", "Ibesikpo Asutan", "Ibiono-Ibom", "Ika", "Ikono", "Ikot Abasi",
            "Ikot Ekpene", "Ini", "Itu", "Mbo", "Mkpat-Enin", "Nsit-Atai", "Nsit-Ibom",
            "Nsit-Ubium", "Obot Akara", "Okobo", "Onna", "Oron", "Oruk Anam", "Udung-Uko",
            "Ukanafun", "Uruan", "Urue-Offong/Oruko", "Uyo"
        ],
        "Anambra" => [
            "Aguata", "Anambra East", "Anambra West", "Anaocha", "Awka North", "Awka South",
            "Ayamelum", "Dunukofia", "Ekwusigo", "Idemili North", "Idemili South", "Ihiala",
            "Njikoka", "Nnewi North", "Nnewi South", "Ogbaru", "Onitsha North", "Onitsha South",
            "Orumba North", "Orumba South", "Oyi"
        ],
        "Bauchi" => [
            "Alkaleri", "Bauchi", "Bogoro", "Damban", "Darazo", "Dass", "Gamawa", "Ganjuwa",
            "Giade", "Itas/Gadau", "Jama'are", "Katagum", "Kirfi", "Misau", "Ningi", "Shira",
            "Tafawa Balewa", "Toro", "Warji", "Zaki"
        ],
        "Bayelsa" => [
            "Brass", "Ekeremor", "Kolokuma/Opokuma", "Nembe", "Ogbia", "Sagbama",
            "Southern Ijaw", "Yenagoa"
        ],
        "Benue" => [
            "Ado", "Agatu", "Apa", "Buruku", "Gboko", "Guma", "Gwer East", "Gwer West",
            "Katsina-Ala", "Konshisha", "Kwande", "Logo", "Makurdi", "Obi", "Ogbadibo",
            "Ohimini", "Oju", "Okpokwu", "Oturkpo", "Tarka", "Ukum", "Ushongo", "Vandeikya"
        ],
        "Borno" => [
            "Abadam", "Askira/Uba", "Bama", "Bayo", "Biu", "Chibok", "Damboa", "Dikwa",
            "Gubio", "Guzamala", "Gwoza", "Hawul", "Jere", "Kaga", "Kala/Balge", "Konduga",
            "Kukawa", "Kwaya Kusar", "Mafa", "Magumeri", "Maiduguri", "Marte", "Mobbar",
            "Monguno", "Ngala", "Nganzai", "Shani"
        ],
        "Cross River" => [
            "Abi", "Akamkpa", "Akpabuyo", "Bakassi", "Bekwarra", "Biase", "Boki",
            "Calabar Municipal", "Calabar South", "Etung", "Ikom", "Obanliku", "Obubra",
            "Obudu", "Odukpani", "Ogoja", "Yakuur", "Yala"
        ],
        "Delta" => [
            "Aniocha North", "Aniocha South", "Bomadi", "Burutu", "Ethiope East", "Ethiope West",
            "Ika North East", "Ika South", "Isoko North", "Isoko South", "Ndokwa East",
            "Ndokwa West", "Okpe", "Oshimili North", "Oshimili South", "Patani", "Sapele",
            "Udu", "Ughelli North", "Ughelli South", "Ukwuani", "Uvwie", "Warri North",
            "Warri South", "Warri South West"
        ],
        "Ebonyi" => [
            "Abakaliki", "Afikpo North", "Afikpo South", "Ebonyi", "Ezza North", "Ezza South",
            "Ikwo", "Ishielu", "Ivo", "Izzi", "Ohaukwu", "Onicha"
        ],
        "Edo" => [
            "Akoko Edo", "Egor", "Esan Central", "Esan North-East", "Esan South-East",
            "Esan West", "Etsako Central", "Etsako East", "Etsako West", "Igueben", "Ikpoba-Okha",
            "Oredo", "Orhionmwon", "Ovia North-East", "Ovia South-West", "Owan East",
            "Owan West", "Uhunmwonde"
        ],
        "Ekiti" => [
            "Ado-Ekiti", "Efon", "Ekiti East", "Ekiti South-West", "Ekiti West", "Emure",
            "Gbonyin", "Ido-Osi", "Ijero", "Ikere", "Ikole", "Ilejemeje", "Irepodun/Ifelodun",
            "Ise/Orun", "Moba", "Oye"
        ],
        "Enugu" => [
            "Aninri", "Awgu", "Enugu East", "Enugu North", "Enugu South", "Ezeagu", "Igbo Etiti",
            "Igbo Eze North", "Igbo Eze South", "Isi Uzo", "Nkanu East", "Nkanu West",
            "Nsukka", "Oji River", "Udenu", "Udi", "Uzo Uwani"
        ],
        "Gombe" => [
            "Akko", "Balanga", "Billiri", "Dukku", "Funakaye", "Gombe", "Kaltungo",
            "Kwami", "Nafada", "Shongom", "Yamaltu/Deba"
        ],
        "Imo" => [
            "Aboh Mbaise", "Ahiazu Mbaise", "Ehime Mbano", "Ezinihitte", "Ideato North",
            "Ideato South", "Ihitte/Uboma", "Ikeduru", "Isiala Mbano", "Isu", "Mbaitoli",
            "Ngor Okpala", "Njaba", "Nkwerre", "Nwangele", "Obowo", "Oguta", "Ohaji/Egbema",
            "Okigwe", "Onuimo", "Orlu", "Orsu", "Oru East", "Oru West", "Owerri Municipal",
            "Owerri North", "Owerri West"
        ],
        "Jigawa" => [
            "Auyo", "Babura", "Biriniwa", "Birnin Kudu", "Buji", "Dutse", "Gagarawa",
            "Garki", "Gumel", "Guri", "Gwaram", "Gwiwa", "Hadejia", "Jahun", "Kafin Hausa",
            "Kazaure", "Kiri Kasama", "Kiyawa", "Maigatari", "Malam Madori", "Miga", "Ringim",
            "Roni", "Sule Tankarkar", "Taura", "Yankwashi"
        ],
        "Kaduna" => [
            "Birnin Gwari", "Chikun", "Giwa", "Igabi", "Ikara", "Jaba", "Jema'a", "Kachia",
            "Kaduna North", "Kaduna South", "Kagarko", "Kajuru", "Kaura", "Kauru", "Kubau",
            "Kudan", "Lere", "Makarfi", "Sabon Gari", "Sanga", "Soba", "Zangon Kataf", "Zaria"
        ],
        "Kano" => [
            "Ajingi", "Albasu", "Bagwai", "Bebeji", "Bichi", "Bunkure", "Dala", "Dambatta",
            "Dawakin Kudu", "Dawakin Tofa", "Doguwa", "Fagge", "Gabasawa", "Garko", "Garun Mallam",
            "Gaya", "Gezawa", "Gwale", "Gwarzo", "Kabo", "Kano Municipal", "Karaye", "Kibiya",
            "Kiru", "Kumbotso", "Kunchi", "Kura", "Madobi", "Makoda", "Minjibir", "Nasarawa",
            "Rano", "Rimin Gado", "Rogo", "Shanono", "Sumaila", "Takai", "Tarauni", "Tofa",
            "Tsanyawa", "Tudun Wada", "Ungogo", "Warawa", "Wudil"
        ],
        "Katsina" => [
            "Bakori", "Batagarawa", "Batsari", "Baure", "Bindawa", "Charanchi", "Dandume",
            "Danja", "Dan Musa", "Daura", "Dutsi", "Dutsin Ma", "Faskari", "Funtua", "Ingawa",
            "Jibia", "Kafur", "Kaita", "Kankara", "Kankia", "Katsina", "Kurfi", "Kusada",
            "Mai'Adua", "Malumfashi", "Mani", "Mashi", "Matazu", "Musawa", "Rimi", "Sabuwa",
            "Safana", "Sandamu", "Zango"
        ],
        "Kebbi" => [
            "Aleiro", "Arewa Dandi", "Argungu", "Augie", "Bagudo", "Birnin Kebbi", "Bunza",
            "Dandi", "Fakai", "Gwandu", "Jega", "Kalgo", "Koko/Besse", "Maiyama", "Ngaski",
            "Sakaba", "Shanga", "Suru", "Wasagu/Danko", "Yauri", "Zuru"
        ],
        "Kogi" => [
            "Adavi", "Ajaokuta", "Ankpa", "Bassa", "Dekina", "Ibaji", "Idah", "Igalamela Odolu",
            "Ijumu", "Kabba/Bunu", "Kogi", "Lokoja", "Mopa Muro", "Ofu", "Ogori/Magongo",
            "Okehi", "Okene", "Olamaboro", "Omala", "Yagba East", "Yagba West"
        ],
        "Kwara" => [
            "Asa", "Baruten", "Edu", "Ekiti", "Ifelodun", "Ilorin East", "Ilorin South",
            "Ilorin West", "Irepodun", "Isin", "Kaiama", "Moro", "Offa", "Oke Ero", "Oyun",
            "Pategi"
        ],
        "Lagos" => [
            "Agege", "Ajeromi-Ifelodun", "Alimosho", "Amuwo-Odofin", "Apapa", "Badagry",
            "Epe", "Eti Osa", "Ibeju-Lekki", "Ifako-Ijaiye", "Ikeja", "Ikorodu", "Kosofe",
            "Lagos Island", "Lagos Mainland", "Mushin", "Ojo", "Oshodi-Isolo", "Shomolu", "Surulere"
        ],
        "Nasarawa" => [
            "Akwanga", "Awe", "Doma", "Karu", "Keana", "Keffi", "Kokona", "Lafia",
            "Nasarawa", "Nasarawa Egon", "Obi", "Toto", "Wamba"
        ],
        "Niger" => [
            "Agaie", "Agwara", "Bida", "Borgu", "Bosso", "Chanchaga", "Edati", "Gbako",
            "Gurara", "Katcha", "Kontagora", "Lapai", "Lavun", "Magama", "Mariga", "Mashegu",
            "Mokwa", "Muya", "Paikoro", "Rafi", "Rijau", "Shiroro", "Suleja", "Tafa",
            "Wushishi"
        ],
        "Ogun" => [
            "Abeokuta North", "Abeokuta South", "Ado-Odo/Ota", "Ewekoro", "Ifo", "Ijebu East",
            "Ijebu North", "Ijebu North East", "Ijebu Ode", "Ikenne", "Imeko Afon", "Ipokia",
            "Obafemi Owode", "Odeda", "Odogbolu", "Ogun Waterside", "Remo North", "Shagamu",
            "Yewa North", "Yewa South"
        ],
        "Ondo" => [
            "Akoko North-East", "Akoko North-West", "Akoko South-East", "Akoko South-West",
            "Akure North", "Akure South", "Ese Odo", "Idanre", "Ifedore", "Ilaje", "Ile Oluji/Okeigbo",
            "Irele", "Odigbo", "Okitipupa", "Ondo East", "Ondo West", "Ose", "Owo"
        ],
        "Osun" => [
            "Aiyedaade", "Aiyedire", "Atakunmosa East", "Atakunmosa West", "Boluwaduro",
            "Boripe", "Ede North", "Ede South", "Egbedore", "Ejigbo", "Ife Central",
            "Ife East", "Ife North", "Ife South", "Ifedayo", "Ifelodun", "Ila", "Ilesa East",
            "Ilesa West", "Irepodun", "Irewole", "Isokan", "Iwo", "Obokun", "Odo Otin",
            "Ola Oluwa", "Olorunda", "Oriade", "Orolu", "Osogbo"
        ],
        "Oyo" => [
            "Afijio", "Akinyele", "Atiba", "Atisbo", "Egbeda", "Ibadan North", "Ibadan North-East",
            "Ibadan North-West", "Ibadan South-East", "Ibadan South-West", "Ibarapa Central",
            "Ibarapa East", "Ibarapa North", "Ido", "Irepo", "Iseyin", "Itesiwaju", "Iwajowa",
            "Kajola", "Lagelu", "Ogbomosho North", "Ogbomosho South", "Ogo Oluwa", "Olorunsogo",
            "Oluyole", "Ona Ara", "Orelope", "Ori Ire", "Oyo East", "Oyo West", "Saki East",
            "Saki West", "Surulere"
        ],
        "Plateau" => [
            "Barkin Ladi", "Bassa", "Bokkos", "Jos East", "Jos North", "Jos South",
            "Kanam", "Kanke", "Langtang North", "Langtang South", "Mangu", "Mikang",
            "Pankshin", "Qua'an Pan", "Riyom", "Shendam", "Wase"
        ],
        "Rivers" => [
            "Abua/Odual", "Ahoada East", "Ahoada West", "Akuku Toru", "Andoni", "Asari-Toru",
            "Bonny", "Degema", "Eleme", "Emuoha", "Etche", "Gokana", "Ikwerre", "Khana",
            "Obio/Akpor", "Ogba/Egbema/Ndoni", "Ogu/Bolo", "Okrika", "Omuma", "Opobo/Nkoro",
            "Oyigbo", "Port Harcourt", "Tai"
        ],
        "Sokoto" => [
            "Binji", "Bodinga", "Dange Shuni", "Gada", "Goronyo", "Gudu", "Gwadabawa",
            "Illela", "Isa", "Kebbe", "Kware", "Rabah", "Sabon Birni", "Shagari", "Silame",
            "Sokoto North", "Sokoto South", "Tambuwal", "Tangaza", "Tureta", "Wamako",
            "Wurno", "Yabo"
        ],
        "Taraba" => [
            "Ardo Kola", "Bali", "Donga", "Gashaka", "Gassol", "Ibi", "Jalingo",
            "Karim Lamido", "Kurmi", "Lau", "Sardauna", "Takum", "Ussa", "Wukari", "Yorro", "Zing"
        ],
        "Yobe" => [
            "Bade", "Bursari", "Damaturu", "Fika", "Fune", "Geidam", "Gujba", "Gulani",
            "Jakusko", "Karasuwa", "Machina", "Nangere", "Nguru", "Potiskum", "Tarmuwa",
            "Yunusari", "Yusufari"
        ],
        "Zamfara" => [
            "Anka", "Bakura", "Birnin Magaji/Kiyaw", "Bukkuyum", "Bungudu", "Gummi",
            "Gusau", "Kaura Namoda", "Maradun", "Maru", "Shinkafi", "Talata Mafara",
            "Chafe", "Zurmi"
        ],
        "FCT Abuja" => [
            "Abaji", "Bwari", "Gwagwalada", "Kuje", "Kwali", "Municipal Area Council (AMAC)"
        ]
    ];


    public static function getImageRequiredDimension(string $type): array
    {
        return Str::startsWith($type, self::HERO_SECTION_MAJOR) ?
            array(1048, 584) :
            array(327, 211);
    }


    //Delivery method
    public const ORDER_DELIVERY_METHOD_COURIER = "Courier";
    public const ORDER_DELIVERY_METHOD_PICKUP = "Pickup";

    //User roles
    public const USER_ROLE_CUSTOMER = "Customer";
    public const USER_ROLE_ADMIN = "Admin";
    public const USER_ROLE_PARTNER = "Partner";
    public const USER_ROLE_SUPER_ADMIN = "Super Admin";


    //Type of order
    public const REPAIR = 'Repair';
    public const PURCHASE = 'Purchase';

    //Sorting fields
    public const PRODUCT_SORT = [
        'Status' => 'active',
        'Date' => 'created_at',
        'Open for bidding' => 'bidding',
        'Bidding open' => 'bidding_active',
        'Rating' => 'current_rating',
        'Category' => 'category'
    ];

    public const ORDER_SORT = [
        'Type' => 'order_type',
        'Price' => 'total_price',
        'Delivery Date' => 'estimated_delivery_date',
        'Payment Status' => 'payment_status',
        'Order Status' => 'order_status',
        'Order Source' => 'order_source',
        'Delivery Method' => 'delivery_method'
    ];

    public const USER_SORT = [
        'Name' => 'name',
        'Email' => 'email',
        'Role' => 'role',
        'Date Ascending' => 'created_at',
        'Date Descending' => '-created_at',
        'Status' => 'status'
    ];

    public const CUSTOMER_SUPPORT_SORT = [
        'Priority' => 'priority',
        'Department' => 'department',
        'Status' => 'status'
    ];

    //Product states
    public const PRODUCT_STATE_NEW = "New";
    public const PRODUCT_STATE_NIGERIA_USED = "Nigeria Used";
    public const PRODUCT_STATE_FOREIGN_USED = "Foreign Used";

    public const ALL_PRODUCT_STATES = [
        self::PRODUCT_STATE_NEW => "New",
        self::PRODUCT_STATE_NIGERIA_USED => "Nigeria Used",
        self::PRODUCT_STATE_FOREIGN_USED => "Foreign Used"
    ];

    public const CART = 'Cart';
    public const CART_REFERENCE = 'cart-reference';

    // Notification channels
    public const NOTIFICATION_CHANNEL_EMAIL = 'Email';
    public const NOTIFICATION_CHANNEL_SMS = 'SMS';
    public const NOTIFICATION_CHANNEL_NONE = 'None';

    // Notification Categories
    public const NOTIFICATION_CATEGORY_ACCOUNT_UPDATE = 'Account Update';
    public const NOTIFICATION_CATEGORY_PASSWORD_UPDATE = 'Password Update';
    public const NOTIFICATION_CATEGORY_LOCK_ACCOUNT = 'Lock';
    public const NOTIFICATION_CATEGORY_UNLOCK_ACCOUNT = 'Unlock';
    public const NOTIFICATION_CATEGORY_DELETE_ACCOUNT = 'Delete';
    public const NOTIFICATION_CATEGORY_SHIPPING_DETAIL = 'Shipping Detail';
    public const NOTIFICATION_CATEGORY_PASSWORD_RESET = 'Password Reset';


    // SUPPORT MESSAGE STATUSES
    public const SUPPORT_MESSAGE_STATUS_UNREAD = 'Unread';
    public const SUPPORT_MESSAGE_STATUS_READ = 'Read';
    public const SUPPORT_MESSAGE_STATUS_DELETED = 'Deleted';


    // CUSTOMER SUPPORT PRIORITIES
    public const CUSTOMER_SUPPORT_PRIORITY_HIGH = 'High';
    public const CUSTOMER_SUPPORT_PRIORITY_MEDIUM = 'Medium';
    public const CUSTOMER_SUPPORT_PRIORITY_LOW = 'Low';

    const ALL_PRIORITIES = [
        self::CUSTOMER_SUPPORT_PRIORITY_HIGH,
        self::CUSTOMER_SUPPORT_PRIORITY_LOW,
        self::CUSTOMER_SUPPORT_PRIORITY_MEDIUM,
    ];


    // CUSTOMER SUPPORT DEPARTMENT
    public const CUSTOMER_SUPPORT_DEPARTMENT_SALES = 'Sales';
    public const CUSTOMER_SUPPORT_DEPARTMENT_REPAIRS = 'Repairs';
    public const CUSTOMER_SUPPORT_DEPARTMENT_CONSULT = 'Consult';

    const ALL_SUPPORT_DEPARTMENTS = [
        self::CUSTOMER_SUPPORT_DEPARTMENT_CONSULT,
        self::CUSTOMER_SUPPORT_DEPARTMENT_SALES,
        self::CUSTOMER_SUPPORT_DEPARTMENT_REPAIRS,
    ];


    //////////////////////////////////// -------------- Chat ------------------/////////////////////////

    //Message types
    public const ORIGIN_WHATSAPP = "whatsapp";
    public const BUTTON_REPLY = "button_reply";
    public const REPLY = "reply";
    public const LIST_REPLY = "list_reply";
    public const TEXT = "text";
    public const INTERACTIVE = "interactive";
    public const MEDIA_IMAGE = "image";
    public const LIST = "list";
    public const BUTTON = "button";

    //User response types
    public const MENU_RESPONSE_SEARCH = "search";
    public const MENU_RESPONSE_COMPUTERS = "computer";
    public const MENU_RESPONSE_PHONES = "phone";
    public const MENU_RESPONSE_ACCESSORIES = "accessories";
    public const MENU_RESPONSE_REPAIR = "repair";
    public const MENU_RESPONSE_SWAP = "swap";
    public const MENU_RESPONSE_CART = "cart";
    public const MENU_RESPONSE_ORDER_STATUS = "order_status";
    public const MENU_RESPONSE_SUPPORT = "support";
    public const MENU_RESPONSE_COMPLETE_REGISTRATION = "complete_reg";


    public const STWIS_CHAT_FOOTER = "@stwis_enterprise";

    //Greetings
    public const GREETINGS_TO_CUSTOMER = [
        'Hi',
        'Yo!',
        'Howdy!',
        "What's up!",
        'Hey!',
        'Hello',
        'Greetings',
        'Good day!',
        'Salutations!',
        'Hi there!',
        'Hey there!',
        'Hiya!',
        'Welcome!',
        'Hola!',
        'Bonjour!',
        'Greetings and salutations!',
        'Good to see you!',
        'Nice to meet you!',
        'How far?',
        'Wetin dey?',
        'Bawoni!',
        'Kedu!',
        'Shalom!',
        'Se wa?',
        'How you dey?',
        'Wassup!',
        'You dey alright?',
        'xup',
        'hwfar',
        'hey'
    ];


    //Customer chat states

    public const CUSTOMER_STATE_IDLE = "state_idle";
    public const CUSTOMER_STATE_SEARCH = "state_search";


    //Chat responses
    public const USER_RESPONSE_LIST_SEARCH_MORE = "search_more:";
    public const USER_RESPONSE_LIST_SEARCH_CANCEL = "search_cancel";
    public const USER_RESPONSE_LIST_PRODUCT = "search_product:";
    const USER_RESPONSE_BUTTON_PRODUCT_ADD_TO_CART = "button_product_cart:";
    const USER_RESPONSE_BUTTON_PRODUCT_CANCEL = "button_product_cancel:";
    const USER_RESPONSE_BUTTON_PRODUCT_MAKE_BID = "button_product_bid:";


//    public static function appendActionOptions(array $productDtos, string $text): array
//    {
//        $lastPage = $productDtos['last'];
//
//        if(!$lastPage) {
//            $productDtos['products'][] = new ChatProductDto(
//                "Browse More",
//                "",
//                Utils::USER_RESPONSE_LIST_SEARCH_MORE . intval(($productDtos['page']) + 1) . ":" . $text);
//
//        }
//
//        $productDtos['products'][] = new ChatProductDto(
//            "Cancel",
//            "",
//            Utils::USER_RESPONSE_LIST_SEARCH_CANCEL);
//        return $productDtos;
//    }


}
