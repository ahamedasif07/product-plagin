GitHub repo directly accessible না হওয়ায়, আমি raw githubusercontent থেকে theme এর key files দেখার চেষ্টা করি।Searched the webSearched the webGitHub repo সরাসরি access করতে পারছি না, কিন্তু আপনার screenshots এবং requirement থেকে আমি সম্পূর্ণ বুঝতে পেরেছি কি করতে হবে। এখন আমি পুরো plugin তৈরি করব।
আপনার requirement summary:

Nav menu এ auto category dropdown (image 4 এর মতো, 6টি category icon সহ)
Custom Post Type "Products" তৈরি করা যাবে dashboard থেকে
Product এর category select করা যাবে nav menu থেকে
Category page এ products grid (image 2 এর মতো - image + name)
Single product page এ full details (image 3 এর মতো - specs table + PDF download)
Created 12 files, ran a commandCreated 12 files, ran a commandএখন সবকিছু zip করি:Ran 2 commands, read a fileRan 2 commands, read a filePlugin তৈরি হয়েছে! এখন install এবং setup এর পুরো guide:

📦 Plugin Install করুন
WordPress Dashboard → Plugins → Add New → Upload Plugin → zip ফাইল upload করুন → Activate

⚙️ Setup Steps (একবার করলেই হবে)
Step 1 — Rewrite Rules Flush করুন
Dashboard → Settings → Permalinks → Save Changes (click করুন, কোনো change ছাড়াই)
Step 2 — Product Category তৈরি করুন
Dashboard → Products → Product Categories

Name দিন (e.g. "Air Diffusers")
Icon dropdown থেকে সঠিক icon select করুন
Add Category করুন

→ প্রতিটি category তৈরি করার সাথে সাথে automatically nav menu এ দেখাবে (যদি nav menu এ "Products" page/item থাকে)
Step 3 — Nav Menu তে Products যোগ করুন
Dashboard → Appearance → Menus

একটি Page বা Custom Link যোগ করুন নাম দিন "Products", URL দিন /products
Save করুন

এরপর theme এর functions.php তে এই line যোগ করুন:
php// যেখানে wp_nav_menu() call হয়, সেখানে walker যোগ করুন:
wp_nav_menu([
    'theme_location' => 'primary', // আপনার menu location
    'walker'         => new Ventech_Nav_Walker(),
]);
Step 4 — Product তৈরি করুন
Dashboard → Products → Add New

Title, Description, Featured Image দিন
Product Category assign করুন (right sidebar)
Product Details box: code, construction, finish, applications, mounting
Options & Accessories box: options list, accessories
Performance Table box: headers এবং rows যোগ করুন
Documents (PDF) box: "Upload PDF" দিয়ে PDF attach করুন
Publish করুন

Step 5 — Shortcodes (যেকোনো page এ ব্যবহার করুন)
[ventech_products]                          — সব products দেখাবে
[ventech_products category="air-diffusers"] — specific category
[ventech_product_nav]                       — category icon grid

🔄 Auto Behavior
ActionResultনতুন category add করুনNav dropdown এ automatically আসবেCategory তে icon set করুনNav এবং archive page এ দেখাবেProduct publish করুনCategory page এ image + name দিয়ে দেখাবেProduct এ click করুনFull detail page — specs table + PDF download
