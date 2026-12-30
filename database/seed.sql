-- Blue Essentials Ltd — demo catalog, store settings and default admin
-- Default admin login: admin@blueessentials.co.ke / Admin@1234 (change it after first login!)

USE `bluessentials`;

INSERT INTO `admin_users` (`name`, `email`, `password_hash`) VALUES
('Store Admin', 'admin@blueessentials.co.ke', '$2y$10$ZiJCLFW2gTUW8vpZurzsN.5mmavKKyF6A.aa0JqIuv693rS8LDKKq');

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('store_name', 'Blue Essentials Ltd'),
('store_tagline', 'Construction Journey Re-imagined.'),
('store_email', 'info@blueessentials.co.ke'),
('store_phone', '+254 712 833 578'),
('store_phone_alt', '+254 741 444 333'),
('store_whatsapp', '254712833578'),
('store_address', 'Crystal Complex, Karuguru Road, Off Eastern Bypass, Nairobi, Kenya'),
('store_hours', 'Mon – Fri · 8:00 AM – 5:00 PM  ·  Sat · 8:00 AM – 2:00 PM'),
('currency_code', 'KES'),
('currency_symbol', 'KSh'),
('shipping_flat_rate', '500'),
('free_shipping_threshold', '15000'),
('low_stock_threshold', '10'),
('announcement', 'Fasteners, fixings, fittings & accessories  ·  Free delivery on orders over KSh 15,000  ·  Trade & project supply'),
('hero_eyebrow', 'Construction journey re-imagined'),
('hero_title', 'Fasteners, fixings and fittings. Supplied for the finished job.'),
('hero_subtitle', 'We supply high quality and competitively priced fasteners, fixings, fittings and accessories to hardware retailers, turnkey project contractors and individual home developers across Kenya.'),
('bank_name', 'Equity Bank'),
('bank_account_name', 'Blue Essentials Ltd'),
('bank_account_number', '0000 0000 0000 00'),
('bank_branch', 'Industrial Area Branch'),
('bank_instructions', 'Use your order number as the payment reference, then send the deposit slip to info@blueessentials.co.ke or WhatsApp us. We will confirm your order once payment clears.');

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `icon`) VALUES
(1, NULL, 'Screws', 'screws', 'Self-tapping screws for MDF, gypsum boards and general fixing.', 'bolt'),
(2, NULL, 'MDF Fittings', 'mdf-fittings', 'Drawer rails, brackets, hinges and handles for cabinets and furniture.', 'cabinet'),
(3, NULL, 'Door Accessories', 'door-accessories', 'Hinges and locks for internal and entry doors.', 'door'),
(4, NULL, 'Tapes', 'tapes', 'Corner tapes and fibreglass mesh tapes for drywall and finishing.', 'tape'),
(5, NULL, 'Bathroom Accessories', 'bathroom-accessories', 'Stainless steel and chrome fittings for bathrooms and washrooms.', 'bath'),
(6, NULL, 'Chrome Pipes & Brackets', 'chrome-pipes-brackets', 'Chrome-plated pipes and brackets for plumbing and fit-out work.', 'pipe'),
(7, 1, 'MDF Screws', 'mdf-screws', 'Fine-thread screws for MDF boards, cabinets and furniture panels.', 'screw'),
(8, 1, 'Gypsum Screws', 'gypsum-screws', 'Black phosphate screws for fixing plasterboard to timber and metal studs.', 'screw'),
(9, 2, 'Drawer Rails', 'drawer-rails', 'Ball-bearing drawer slides and runners for cabinets and drawers.', 'cabinet'),
(10, 2, 'Brackets', 'brackets', 'Shelf brackets and support brackets for cabinets and shelving.', 'bolt'),
(11, 2, 'Cabinet Hinges', 'cabinet-hinges', 'Concealed and soft-close hinges for kitchen and furniture cabinets.', 'door'),
(12, 2, 'Cabinet Handles', 'cabinet-handles', 'Pulls and knobs for cabinet doors and drawers.', 'cabinet'),
(13, 3, 'Door Hinges', 'door-hinges', 'Butt hinges and door hinges for internal and entry doors.', 'door'),
(14, 3, 'Door Locks', 'door-locks', 'Indoor latch locks and lever entry door locks.', 'lock'),
(15, 4, 'Corner Tapes', 'corner-tapes', 'Flexible metal corner tape for reinforcing drywall corners.', 'tape'),
(16, 4, 'Fiber Tapes', 'fiber-tapes', 'Self-adhesive fibreglass mesh tape for joints and cracks.', 'tape'),
(17, 5, 'Soap Holder', 'soap-holder', 'Wall-mounted soap dishes and holders.', 'bath'),
(18, 5, 'Tissue Paper Holder', 'tissue-paper-holder', 'Toilet paper holders and tissue dispensers.', 'bath'),
(19, 5, 'Towel Bar', 'towel-bar', 'Towel rails, towel racks and double towel bars.', 'bath'),
(20, 5, 'Corner Basket', 'corner-basket', 'Shower corner baskets and storage caddies.', 'bath'),
(21, 5, 'Towel Ring', 'towel-ring', 'Wall-mounted towel rings and holders.', 'bath'),
(22, 5, 'Glass Shelf', 'glass-shelf', 'Tempered glass bathroom shelves with chrome fittings.', 'bath');

INSERT INTO `products`
(`id`, `category_id`, `name`, `slug`, `sku`, `short_description`, `description`, `specs`, `price`, `compare_at_price`, `stock`, `units_sold`, `unit`, `image`, `featured`, `is_active`) VALUES
(1, 7, 'MDF Screws 3.5 × 16mm (500 pcs)', 'mdf-screws-3-5-x-16mm-500-pcs', 'BE-SC-001',
 'Fine-thread screws for MDF boards, cabinets and furniture panels.',
 'Fine-thread MDF screws with a countersunk head that sits flush in board and laminate. The sharp point and deep thread bite cleanly into MDF without splitting the panel.\n\nSold as a box of 500 pieces in a resealable tub. A dependable everyday screw for cabinet makers, joiners and site fit-out teams.',
 '{"Size":"3.5 × 16 mm","Thread":"Fine (MDF)","Head":"Countersunk Phillips","Material":"Carbon steel","Finish":"Zinc plated","Pack size":"500 pieces"}',
 480.00, 550.00, 320, 24, 'box (500 pcs)', 'assets/img/products/mdf-screws.svg', 0, 1),

(2, 7, 'MDF Screws 4 × 40mm (500 pcs)', 'mdf-screws-4-x-40mm-500-pcs', 'BE-SC-002',
 'Longer fine-thread MDF screws for thicker panels and joinery.',
 'A longer fine-thread screw for joining thicker MDF panels, carcasses and furniture frames. The countersunk head pulls flush and the fine thread grips board without stripping.\n\nSold as a box of 500 pieces. Drive with a standard PH2 bit at moderate torque.',
 '{"Size":"4 × 40 mm","Thread":"Fine (MDF)","Head":"Countersunk Phillips","Material":"Carbon steel","Finish":"Zinc plated","Pack size":"500 pieces"}',
 650.00, NULL, 280, 18, 'box (500 pcs)', 'assets/img/products/wood-screws.svg', 0, 1),

(3, 8, 'Gypsum Screws 3.5 × 25mm (1000 pcs)', 'gypsum-screws-3-5-x-25mm-1000-pcs', 'BE-SC-003',
 'Black phosphate screws for fixing plasterboard to timber and metal studs.',
 'Black phosphate drywall screws with a sharp bugle head that sinks cleanly below the paper face without tearing it. The coarse thread grips timber and metal studs quickly, making ceiling and partition fixing fast.\n\nSold as a box of 1,000 pieces. Suitable for single-layer 12 mm plasterboard on timber and light-gauge steel.',
 '{"Size":"3.5 × 25 mm","Type":"Drywall / gypsum","Head":"Bugle Phillips","Material":"Hardened carbon steel","Finish":"Black phosphate","Pack size":"1000 pieces"}',
 790.00, 900.00, 540, 52, 'box (1000 pcs)', 'assets/img/products/gypsum-screws.svg', 1, 1),

(4, 8, 'Gypsum Screws 3.5 × 35mm (1000 pcs)', 'gypsum-screws-3-5-x-35mm-1000-pcs', 'BE-SC-004',
 'Longer black phosphate screws for double-board and ceiling work.',
 'A longer drywall screw for double-boarded partitions, ceilings and studs set further back. The bugle head and black phosphate finish match the rest of the range.\n\nSold as a box of 1,000 pieces. Ideal for 24 mm double-layer plasterboard and acoustic ceilings.',
 '{"Size":"3.5 × 35 mm","Type":"Drywall / gypsum","Head":"Bugle Phillips","Material":"Hardened carbon steel","Finish":"Black phosphate","Pack size":"1000 pieces"}',
 890.00, NULL, 410, 21, 'box (1000 pcs)', 'assets/img/products/gypsum-screws.svg', 0, 1),

(5, 9, 'Drawer Rail 350mm (Single Extension)', 'drawer-rail-350mm-single-extension', 'BE-MF-001',
 'Single-extension ball-bearing drawer rail for cabinets and pedestals.',
 'A 350 mm single-extension drawer rail running on steel ball bearings for smooth, quiet movement. The zinc-plated finish resists rust and the side-mount design fits standard cabinet pedestals.\n\nSold as a pair with fixing screws. Load rated for everyday kitchen, bedroom and office drawers.',
 '{"Length":"350 mm","Extension":"Single (3/4)","Mechanism":"Ball bearing","Material":"Cold-rolled steel","Finish":"Zinc plated","Pack contents":"Pair + screws"}',
 420.00, NULL, 520, 27, 'pair', 'assets/img/products/drawer-rail.svg', 0, 1),

(6, 9, 'Drawer Rail AB 350mm (Soft-Close)', 'drawer-rail-ab-350mm-soft-close', 'BE-MF-002',
 'Full-extension soft-close drawer rail with quick-release runners.',
 'A full-extension soft-close drawer rail with an integrated damper that pulls the drawer gently shut. The quick-release lever lets you lift the drawer out for cleaning or fitting.\n\nSold as a pair with fixing screws. 350 mm length, side-mount, 45 kg load rating.',
 '{"Length":"350 mm","Extension":"Full","Mechanism":"Ball bearing + soft close","Load rating":"45 kg","Material":"Cold-rolled steel","Pack contents":"Pair + screws"}',
 680.00, 780.00, 478, 39, 'pair', 'assets/img/products/drawer-rail.svg', 1, 1),

(7, 10, 'L-Shaped Shelf Bracket 200mm (2 pcs)', 'l-shaped-shelf-bracket-200mm-2-pcs', 'BE-MF-003',
 'Powder-coated steel shelf brackets for cupboards, shelves and worktops.',
 'Heavy-gauge L-shaped shelf brackets with reinforced ribs and a powder-coated finish. Two sizes of countersunk holes take standard screws, and the clean white finish suits cabinets, shelves and utility rooms.\n\nSold as a pack of 2 brackets. Fixings not included.',
 '{"Size":"200 × 150 mm","Material":"Steel","Finish":"Powder-coated white","Load per pair":"Up to 30 kg","Pack contents":"2 brackets","Fixings":"Not included"}',
 380.00, 450.00, 360, 45, 'pack (2 pcs)', 'assets/img/products/bracket.svg', 0, 1),

(8, 11, 'Soft-Close Cabinet Hinges 35mm (2 pcs)', 'soft-close-cabinet-hinges-35mm-2-pcs', 'BE-MF-004',
 'Concealed clip-on cabinet hinges with built-in soft-close damper.',
 'Concealed European-style cabinet hinges with a 35 mm cup and an integrated soft-close damper. The clip-on mounting plate makes fitting and removal quick, and the three-way adjustment lets you line up doors precisely.\n\nSold as a pair with mounting plates and screws. Suits 16 – 18 mm cabinet doors.',
 '{"Cup diameter":"35 mm","Opening angle":"110°","Closing":"Soft-close damper","Mounting":"Clip-on plate","Adjustment":"3-way","Pack contents":"2 hinges + plates + screws"}',
 520.00, 600.00, 620, 57, 'pack (2 pcs)', 'assets/img/products/cabinet-hinge.svg', 1, 1),

(9, 12, 'Brushed Nickel Cabinet Handles 128mm (2 pcs)', 'brushed-nickel-cabinet-handles-128mm-2-pcs', 'BE-MF-005',
 'Brushed nickel bar handles for kitchen cabinet doors and drawers.',
 'Slim bar handles in a brushed nickel finish that resists fingerprints and matches modern kitchen and wardrobe fittings. The solid zinc-alloy body and 128 mm hole centres fit standard cabinet doors.\n\nSold as a pack of 2 handles with fixing bolts. A clean, understated pull for drawers and base units.',
 '{"Hole centres":"128 mm","Overall length":"168 mm","Material":"Zinc alloy","Finish":"Brushed nickel","Projection":"32 mm","Pack contents":"2 handles + bolts"}',
 560.00, NULL, 470, 63, 'pack (2 pcs)', 'assets/img/products/cabinet-handle.svg', 1, 1),

(10, 13, 'Door Hinges 4" (Stainless Steel, Pair)', 'door-hinges-4-inch-stainless-steel-pair', 'BE-DA-001',
 'Grade 304 stainless steel butt hinges for internal and entry doors.',
 'A pair of grade 304 stainless steel door hinges with a satin finish that stands up to humid coastal air and daily use. The non-removable pin and precision-rolled leaves give a smooth, quiet swing on internal and exterior doors.\n\nSold as a matched pair with colour-matched screws.',
 '{"Material":"Grade 304 stainless steel","Size":"4 inch (102 mm)","Thickness":"2.5 mm","Finish":"Satin brushed","Pack contents":"1 pair + screws","Pin type":"Non-removable stainless pin"}',
 450.00, 550.00, 197, 33, 'pair', 'assets/img/products/butt-hinge.svg', 1, 1),

(11, 14, 'Generic European Indoor Latch Door Lock — Black', 'generic-european-indoor-latch-door-lock-black', 'BE-DA-002',
 'Slim indoor latch lock and lever handle set for bedrooms and offices.',
 'A matte black European-style indoor latch lock with a slim lever handle and a magnetic latch. The set is designed for interior doors where a clean, modern look matters, and the concealed fixing screws keep the faceplate tidy.\n\nSupplied as a complete set: both handles, 50 mm latch, spindle, strike plate and fixings. Suits 35 – 45 mm door thickness.',
 '{"Type":"Indoor latch lock","Finish":"Matte black","Backset":"50 mm","Door thickness":"35 – 45 mm","Lever":"Reversible","Pack contents":"2 handles, latch, strike, spindle, fixings"}',
 1450.00, 1700.00, 524, 99, 'set', 'assets/img/products/cylinder-lock.svg', 1, 1),

(12, 14, 'Wave Style Lever Entry Door Lock — Satin Nickel', 'wave-style-lever-entry-door-lock-satin-nickel', 'BE-DA-003',
 'Wave-style lever entry door lock with satin nickel finish.',
 'An ergonomic wave-style lever handle on a rounded rosette, finished in satin nickel. The entry lock mechanism includes a latch bolt and deadbolt, and the solid zinc-alloy body gives a reassuring weight every time you open the door.\n\nSupplied as a complete set with two keys, latch, strike plate, spindle and fixing screws. Suits 35 – 50 mm doors.',
 '{"Type":"Entry door lock","Finish":"Satin nickel","Lever":"Wave style","Material":"Zinc alloy","Backset":"60 mm","Keys":"2 included"}',
 1850.00, 2200.00, 711, 91, 'set', 'assets/img/products/lever-handle.svg', 1, 1),

(13, 15, 'Corner Tape 30M — Flexible Metal Corner Tape', 'corner-tape-30m-flexible-metal-corner-tape', 'BE-TP-001',
 'Flexible metal corner tape for reinforcing drywall corners and reveals.',
 'A 30-metre roll of flexible metal corner tape that bends around 90-degree corners without kinking. The galvanised steel strips keep external corners and window reveals straight, while the paper face takes joint compound and paint cleanly.\n\nUse with all-purpose jointing compound. Ideal for plasterboard partitions, ceilings and drywall corners.',
 '{"Length":"30 m","Width":"50 mm","Core":"Galvanised steel strips","Face":"Paper","Use":"Drywall external corners","Roll":"30 m per roll"}',
 520.00, 620.00, 300, 46, 'roll', 'assets/img/products/corner-tape.svg', 1, 1),

(14, 16, 'Fiber Tape 45m — Self-Adhesive Mesh Tape', 'fiber-tape-45m-self-adhesive-mesh-tape', 'BE-TP-002',
 'Self-adhesive fibreglass mesh tape for plasterboard joints and cracks.',
 'A 45-metre roll of self-adhesive fibreglass mesh tape that sticks straight to boards without joint compound first. The open mesh lets compound key through for a strong, crack-resistant joint on plasterboard, blockwork and repair patches.\n\nIdeal for flat joints, internal corners and crack repairs before skimming or painting.',
 '{"Length":"45 m","Width":"50 mm","Material":"Fibreglass mesh","Adhesive":"Self-adhesive","Use":"Joints, corners & cracks","Roll":"45 m per roll"}',
 380.00, NULL, 350, 31, 'roll', 'assets/img/products/fiber-tape.svg', 0, 1),

(15, 17, 'Soap Dish — Stainless Steel Soap Holder', 'soap-dish-stainless-steel-soap-holder', 'BE-BA-001',
 'Wall-mounted stainless steel soap dish with a polished finish.',
 'A wall-mounted soap dish in polished stainless steel with a removable drip tray. The mirror finish resists rust in steamy bathrooms and wipes clean in seconds.\n\nSupplied with concealed wall fixings and a template for drilling. A simple upgrade for family bathrooms, guest washrooms and rental properties.',
 '{"Material":"Grade 304 stainless steel","Finish":"Polished chrome","Mounting":"Wall-mounted concealed fixing","Drainage":"Removable drip tray","Fixings":"Included","Unit":"Single piece"}',
 650.00, 750.00, 242, 88, 'piece', 'assets/img/products/soap-dish.svg', 0, 1),

(16, 17, 'Soap Dish AB — Brushed Finish Soap Holder', 'soap-dish-ab-brushed-finish-soap-holder', 'BE-BA-002',
 'Brushed-finish wall-mounted soap holder with a removable dish.',
 'A brushed-finish soap holder that hides water spots better than polished chrome. The removable dish lifts out for rinsing, and the stainless steel body is built for daily use.\n\nSupplied with fixings. Pairs with our brushed and satin nickel bathroom fittings.',
 '{"Material":"Grade 304 stainless steel","Finish":"Brushed nickel","Mounting":"Wall-mounted concealed fixing","Drainage":"Removable dish","Fixings":"Included","Unit":"Single piece"}',
 720.00, NULL, 260, 41, 'piece', 'assets/img/products/soap-dish.svg', 0, 1),

(17, 18, 'Tissue Holder — Stainless Steel Toilet Paper Holder', 'tissue-holder-stainless-steel-toilet-paper-holder', 'BE-BA-003',
 'Wall-mounted stainless steel toilet paper holder with a hinged bar.',
 'A sturdy wall-mounted tissue holder with a hinged bar that lifts for quick roll changes. The stainless steel body and polished finish stand up to humid bathrooms without spotting or rusting.\n\nSupplied with wall fixings. Fits standard roll widths.',
 '{"Material":"Grade 304 stainless steel","Finish":"Polished chrome","Bar":"Hinged","Mounting":"Wall-mounted concealed fixing","Fixings":"Included","Unit":"Single piece"}',
 580.00, 680.00, 642, 68, 'piece', 'assets/img/products/tissue-holder.svg', 0, 1),

(18, 18, 'Tissue Holder AB — Tissue Holder with Phone Shelf', 'tissue-holder-ab-tissue-holder-with-phone-shelf', 'BE-BA-004',
 'Bathroom tissue holder with an integrated top shelf for phones.',
 'A clever two-in-one tissue holder with a flat top shelf that keeps a phone or spare roll off the cistern. The brushed finish resists fingerprints in busy family bathrooms.\n\nThe hinged bar lifts for easy roll changes. Supplied with concealed wall fixings.',
 '{"Material":"Grade 304 stainless steel","Finish":"Brushed nickel","Extra":"Top shelf for phone or spare roll","Mounting":"Wall-mounted concealed fixing","Fixings":"Included","Unit":"Single piece"}',
 890.00, 1050.00, 910, 90, 'piece', 'assets/img/products/tissue-holder.svg', 1, 1),

(19, 19, 'Double Towel Bar — Stainless Steel Towel Rail', 'double-towel-bar-stainless-steel-towel-rail', 'BE-BA-005',
 'Double-rail wall-mounted towel bar in polished stainless steel.',
 'Two rails on a single pair of wall posts give twice the drying space in the same footprint. The tubular stainless steel rails are welded square and finished in polished chrome.\n\nSupplied with concealed wall fixings. Great for family bathrooms and guest washrooms.',
 '{"Material":"Grade 304 stainless steel","Finish":"Polished chrome","Rails":"Double","Length":"600 mm","Mounting":"Wall-mounted concealed fixing","Fixings":"Included"}',
 1400.00, 1600.00, 300, 58, 'piece', 'assets/img/products/towel-bar.svg', 0, 1),

(20, 19, 'Towel Rack — 2-Tier Wall Mounted Towel Rack', 'towel-rack-2-tier-wall-mounted', 'BE-BA-006',
 'Two-tier wall-mounted towel rack with a folding lower shelf.',
 'A 2-tier towel rack with a folding lower shelf that swings flat against the wall when not in use. Ideal for hanging towels to dry and laying out fresh linen in guest bathrooms.\n\nStainless steel with a polished finish, supplied with wall fixings.',
 '{"Material":"Grade 304 stainless steel","Finish":"Polished chrome","Tiers":"2","Lower shelf":"Foldable","Mounting":"Wall-mounted concealed fixing","Fixings":"Included"}',
 2400.00, 2750.00, 289, 111, 'piece', 'assets/img/products/towel-bar.svg', 1, 1),

(21, 20, 'Drench Double Shower Corner Basket', 'drench-double-shower-corner-basket', 'BE-BA-007',
 'Two-tier shower corner basket in rust-resistant stainless steel.',
 'A two-tier corner basket that tucks into the shower corner and holds shampoo, soap and sponges. The stainless steel wire and mirror finish resist rust and limescale in daily use.\n\nFits 90-degree tiled corners and fixes with the supplied brackets and screws.',
 '{"Material":"Grade 304 stainless steel","Finish":"Polished chrome","Tiers":"2","Shape":"Corner","Mounting":"Wall-mounted","Fixings":"Included"}',
 1950.00, 2300.00, 166, 34, 'piece', 'assets/img/products/corner-basket.svg', 1, 1),

(22, 21, 'Towel Ring — Stainless Steel Towel Holder', 'towel-ring-stainless-steel-towel-holder', 'BE-BA-008',
 'Round wall-mounted towel ring with a concealed fixing plate.',
 'A round towel ring with a smooth swivel action and a concealed fixing plate for a clean wall finish. The polished stainless steel ring resists rust in humid bathrooms.\n\nSupplied with fixings. Pairs with our towel bars and soap holders for a matched look.',
 '{"Material":"Grade 304 stainless steel","Finish":"Polished chrome","Ring diameter":"170 mm","Mounting":"Wall-mounted concealed fixing","Fixings":"Included"}',
 520.00, 620.00, 379, 121, 'piece', 'assets/img/products/towel-ring.svg', 1, 1),

(23, 22, 'Glass Shelf — Bathroom Tempered Glass Shelf', 'glass-shelf-bathroom-tempered-glass-shelf', 'BE-BA-009',
 'Tempered glass bathroom shelf with chrome wall brackets.',
 'A 50 cm tempered glass shelf with polished chrome wall brackets for holding toiletries, candles and spare rolls. The safety-glass edges are rounded and the brackets hide the fixings.\n\nSupplied with wall plugs and screws. Maximum load 10 kg.',
 '{"Material":"Tempered safety glass","Glass thickness":"8 mm","Length":"500 mm","Depth":"130 mm","Brackets":"Chrome-plated","Max load":"10 kg"}',
 1150.00, NULL, 94, 19, 'piece', 'assets/img/products/glass-shelf.svg', 0, 1),

(24, 5, 'Bathroom Accessories Set (6 PCS, Stainless Steel)', 'bathroom-accessories-set-6-pcs-stainless-steel', 'BE-BA-010',
 'Six-piece stainless steel bathroom set for a complete fitted look.',
 'A matching six-piece bathroom set in polished stainless steel: soap dish, tissue holder, towel ring, towel bar, corner basket and glass shelf. Buying the set gives you one consistent finish across the whole room.\n\nEach piece comes with concealed wall fixings. Ideal for new builds, renovations and guest houses.',
 '{"Pieces":"6","Material":"Grade 304 stainless steel","Finish":"Polished chrome","Includes":"Soap dish, tissue holder, towel ring, towel bar, corner basket, glass shelf","Fixings":"Included for every piece"}',
 3850.00, 4600.00, 120, 37, 'set', 'assets/img/products/bathroom-set.svg', 1, 1),

(25, 6, 'Chrome Pipe 1m — Chrome-Plated Copper Pipe', 'chrome-pipe-1m-chrome-plated-copper-pipe', 'BE-CP-001',
 'Chrome-plated copper pipe for exposed plumbing and heated towel rails.',
 'A 1-metre chrome-plated copper pipe for exposed bathroom plumbing, radiator feeds and heated towel rails. The copper core carries hot and cold water and the mirror chrome finish is ready to show.\n\n22 mm outside diameter. Cut with a fine-tooth blade or pipe cutter and seal with chrome compression fittings.',
 '{"Length":"1 m","Diameter":"22 mm","Material":"Copper, chrome-plated","Finish":"Mirror chrome","Max temperature":"120°C","Use":"Exposed plumbing & heating"}',
 980.00, NULL, 240, 22, 'length', 'assets/img/products/chrome-pipe.svg', 1, 1),

(26, 6, 'Chrome Pipe Bracket 22mm (2 pcs)', 'chrome-pipe-bracket-22mm-2-pcs', 'BE-CP-002',
 'Chrome-plated pipe clips for fixing 22 mm chrome pipe to walls.',
 'A pair of chrome-plated pipe brackets that hold 22 mm chrome pipe neatly against the wall. The screw cap covers the fixing screw for a clean finish.\n\nSupplied with wall plugs and screws. Suitable for chrome copper and PEX pipes.',
 '{"Pipe size":"22 mm","Material":"Chrome-plated brass","Mounting":"Wall screw","Pack contents":"2 brackets + fixings","Finish":"Mirror chrome"}',
 420.00, NULL, 180, 12, 'pack (2 pcs)', 'assets/img/products/bracket.svg', 0, 1);
