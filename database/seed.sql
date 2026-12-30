-- BluEssentials Hardware — demo catalog and store settings
-- Default admin login: admin@bluessentials.test / Admin@1234 (change it after first login!)

USE `bluessentials`;

INSERT INTO `admin_users` (`name`, `email`, `password_hash`) VALUES
('Store Admin', 'admin@bluessentials.test', '$2y$10$ZiJCLFW2gTUW8vpZurzsN.5mmavKKyF6A.aa0JqIuv693rS8LDKKq');

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('store_name', 'BluEssentials Hardware'),
('store_tagline', 'Trade-grade hardware, priced for everyone.'),
('store_email', 'sales@bluessentials.co.ke'),
('store_phone', '+254 700 000 000'),
('store_whatsapp', '254700000000'),
('store_address', 'Enterprise Road, Industrial Area, Nairobi, Kenya'),
('store_hours', 'Mon – Sat · 8:00 AM – 6:00 PM'),
('currency_code', 'KES'),
('currency_symbol', 'KSh'),
('shipping_flat_rate', '500'),
('free_shipping_threshold', '15000'),
('low_stock_threshold', '10'),
('announcement', 'Free delivery on orders over KSh 15,000  ·  Genuine trade-grade stock  ·  Nationwide shipping'),
('hero_eyebrow', 'Kenya\'s trade hardware partner'),
('hero_title', 'Trade-grade hardware. Built for the finished job.'),
('hero_subtitle', 'Hinges, pipes, fittings and finishes — imported in bulk, quality checked, and delivered to your site at prices that respect your margin.'),
('bank_name', 'Equity Bank'),
('bank_account_name', 'BluEssentials Hardware Ltd'),
('bank_account_number', '0000 0000 0000 00'),
('bank_branch', 'Industrial Area Branch'),
('bank_instructions', 'Use your order number as the payment reference, then send the deposit slip to sales@bluessentials.co.ke or WhatsApp us. We will confirm your order once payment clears.');

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `icon`) VALUES
(1, 'Door Hardware', 'door-hardware', 'Hinges, closers, handles and locksets for every doorway.', 'door'),
(2, 'Plumbing & Fittings', 'plumbing-fittings', 'Pipes, valves, taps and connectors built to hold.', 'droplet'),
(3, 'Fasteners & Fixings', 'fasteners-fixings', 'Screws, anchors and plugs that keep it all together.', 'bolt'),
(4, 'Tiling & Finishes', 'tiling-finishes', 'Tiles, adhesives and sealants for clean, lasting finishes.', 'tile'),
(5, 'Site Essentials', 'site-essentials', 'Everyday consumables that keep the crew moving.', 'truck');

INSERT INTO `products`
(`id`, `category_id`, `name`, `slug`, `sku`, `short_description`, `description`, `specs`, `price`, `compare_at_price`, `stock`, `unit`, `image`, `featured`, `is_active`) VALUES
(1, 1, '4-Inch Stainless Steel Butt Hinge', '4-inch-stainless-steel-butt-hinge', 'BE-DH-001',
 'Grade 304 stainless steel butt hinge for interior and exterior doors.',
 'A pair of grade 304 stainless steel butt hinges engineered for smooth, quiet operation on interior and exterior doors. Precision-rolled leaves sit flush in mortised frames, while the satin finish resists fingerprints and corrosion in damp conditions.\n\nSupplied as a matched pair with colour-matched screws and a stainless steel pin. Ideal for residential doors, office fit-outs and light commercial projects.',
 '{"Material":"Grade 304 stainless steel","Size":"4 inch (102 mm)","Thickness":"2.5 mm","Finish":"Satin brushed","Pack contents":"1 pair + screws","Pin type":"Non-removable stainless pin"}',
 450.00, 550.00, 240, 'pair', 'assets/img/products/butt-hinge.svg', 1, 1),

(2, 1, 'Heavy-Duty Hydraulic Door Closer', 'heavy-duty-hydraulic-door-closer', 'BE-DH-002',
 'Adjustable overhead closer for smooth, controlled door closing.',
 'A robust overhead door closer with independent sweep and latch speed valves, so you can fine-tune every door on site. The hydraulic body is tested for high-traffic use and the arm assembly is fully reversible for left or right-hand mounting.\n\nDesigned for fire doors, shopfronts, offices and apartment blocks. Fixing screws and a template guide are included in the box.',
 '{"Door weight":"40 – 85 kg","Max door width":"1,100 mm","Adjustment":"Sweep & latch speed valves","Body":"Powder-coated aluminium alloy","Mounting":"Universal (left / right)","Warranty":"12 months"}',
 4850.00, 5600.00, 36, 'unit', 'assets/img/products/door-closer.svg', 1, 1),

(3, 1, 'Satin Brass Lever Door Handle', 'satin-brass-lever-door-handle', 'BE-DH-003',
 'Modern lever set with privacy turn and tubular latch.',
 'A contemporary lever handle on a round rose, finished in warm satin brass. The solid feel and crisp spring return come from a zinc-alloy core and a properly tensioned spindle — no drooping levers after a few months of daily use.\n\nEach set includes both handles, a 60 mm tubular latch, spindle, fixings and a privacy turn for bathrooms and bedrooms.',
 '{"Material":"Zinc alloy","Finish":"Satin brass","Backset":"60 mm","Door thickness":"35 – 50 mm","Rose diameter":"52 mm","Includes":"Pair of levers, latch, spindle, screws"}',
 3200.00, 3800.00, 58, 'set', 'assets/img/products/lever-handle.svg', 1, 1),

(4, 1, 'Euro Profile Cylinder Lock', 'euro-profile-cylinder-lock', 'BE-DH-004',
 '6-pin anti-pick cylinder with three keys for added security.',
 'A euro profile cylinder with six pins, an anti-pick profile and a hardened steel cam. The 70 mm length suits standard 35/35 door preparations and is a direct upgrade for most timber and metal entrance doors.\n\nSupplied with three nickel-plated brass keys. Additional keys can be cut to order at any good locksmith.',
 '{"Profile":"Euro (35/35)","Total length":"70 mm","Pins":"6-pin anti-pick","Material":"Solid brass body, hardened cam","Keys":"3 brass keys included","Finish":"Nickel plated"}',
 1650.00, NULL, 72, 'piece', 'assets/img/products/cylinder-lock.svg', 0, 1),

(5, 2, '20mm PVC Pressure Pipe (4m)', '20mm-pvc-pressure-pipe-4m', 'BE-PL-001',
 'High-pressure uPVC pipe for cold water supply lines.',
 'Extruded uPVC pressure pipe rated to PN16 for mains cold water supply and irrigation feeds. The smooth bore keeps pressure loss low, and the consistent wall thickness makes solvent-weld joints quick and reliable.\n\nSold as a 4-metre length. Pair with our 20 mm elbows, tees and solvent cement for a complete run.',
 '{"Diameter":"20 mm","Length":"4 m","Pressure rating":"PN16 (16 bar)","Material":"uPVC","Standard":"ISO 1452","Colour":"Blue"}',
 380.00, 420.00, 500, 'length', 'assets/img/products/pvc-pipe.svg', 1, 1),

(6, 2, '25mm PVC 90° Elbow', '25mm-pvc-90-elbow', 'BE-PL-002',
 'Solvent-weld elbow for clean 90-degree direction changes.',
 'A precision-moulded 25 mm pressure elbow with deep sockets for a strong solvent-weld joint. The smooth internal radius keeps flow efficient around corners on cold water runs.\n\nUse with 25 mm uPVC pressure pipe and PVC solvent cement. Pressure rated to PN16.',
 '{"Diameter":"25 mm","Angle":"90°","Connection":"Socket weld","Material":"uPVC","Pressure rating":"PN16","Colour":"Blue"}',
 85.00, NULL, 860, 'piece', 'assets/img/products/pvc-elbow.svg', 0, 1),

(7, 2, 'Full-Bore Brass Ball Valve', 'full-bore-brass-ball-valve', 'BE-PL-003',
 'Quarter-turn brass valve for reliable full-flow isolation.',
 'A forged brass ball valve with a chrome-plated ball and a full-bore design that keeps pressure drop to a minimum. The lever turns a smooth 90 degrees between fully open and fully closed, making it ideal for main isolators and appliance feeds.\n\nFemale threaded ends suit standard BSP fittings. Pressure tested to 16 bar.',
 '{"Size":"1/2 inch BSP","Body":"Forged brass","Ball":"Chrome-plated brass","Handle":"Vinyl-coated steel lever","Max pressure":"16 bar","Connection":"Female × female"}',
 1250.00, 1500.00, 64, 'piece', 'assets/img/products/ball-valve.svg', 1, 1),

(8, 2, 'Chrome Basin Mixer Tap', 'chrome-basin-mixer-tap', 'BE-PL-004',
 'Ceramic-cartridge mixer with a mirror-chrome finish.',
 'A single-lever basin mixer built around a 35 mm ceramic cartridge for smooth temperature and flow control. The solid brass body is triple-plated in chrome for a mirror finish that stands up to daily use in family bathrooms and guest washrooms.\n\nSupplied with two flexible 50 cm hoses, a fixing kit and a Neoperl-style aerator for a soft, splash-free stream.',
 '{"Material":"Solid brass","Finish":"Mirror chrome","Cartridge":"35 mm ceramic","Spout height":"118 mm","Flow rate":"6 L/min aerated","Hoses":"2 × 50 cm stainless braided"}',
 6400.00, 7500.00, 28, 'piece', 'assets/img/products/basin-mixer.svg', 1, 1),

(9, 2, '25mm PPR Hot & Cold Pipe', '25mm-ppr-hot-cold-pipe', 'BE-PL-005',
 'Heat-fusion PPR pipe for hot and cold water systems.',
 'Polypropylene random copolymer (PPR) pipe for concealed hot and cold runs. Joined with a heat-fusion tool, the pipe and fitting become one continuous piece — no glue, no thread tape and no leak-prone joints inside the wall.\n\nRated to PN20 and suitable for temperatures up to 95°C. Sold as a 4-metre length.',
 '{"Diameter":"25 mm","Length":"4 m","Pressure rating":"PN20","Max temperature":"95°C","Material":"PPR (Type 3)","Colour":"Grey"}',
 720.00, NULL, 180, 'length', 'assets/img/products/ppr-pipe.svg', 0, 1),

(10, 3, 'Self-Drilling Wood Screws (100 pcs)', 'self-drilling-wood-screws-100-pcs', 'BE-FX-001',
 'Zinc-plated countersunk screws for timber and light framing.',
 'Sharp, self-drilling wood screws with a countersunk Phillips head that sits flush in timber, MDF and chipboard. The coarse thread bites quickly and the zinc plating gives dependable corrosion resistance for indoor and sheltered outdoor use.\n\nSupplied in a resealable box of 100 pieces. A dependable everyday screw for joinery, cabinetry and site repairs.',
 '{"Size":"8 × 50 mm","Head":"Countersunk Phillips","Material":"Carbon steel","Finish":"Zinc plated","Drive":"PH2","Pack size":"100 pieces"}',
 550.00, 650.00, 150, 'box (100 pcs)', 'assets/img/products/wood-screws.svg', 1, 1),

(11, 3, 'M10 Expansion Anchor Bolts (10 pcs)', 'm10-expansion-anchor-bolts-10-pcs', 'BE-FX-002',
 'Heavy-duty sleeve anchors for concrete and masonry.',
 'Four-segment expansion anchors designed for fixing brackets, shelving, racking and heavy frames into concrete or solid block. Tightening the nut pulls a tapered cone through the sleeve, expanding it firmly against the drilled hole.\n\nZinc-plated for indoor and sheltered use. Sold in a pack of 10 with nuts and washers fitted.',
 '{"Size":"M10 × 80 mm","Material":"Zinc-plated carbon steel","Drill hole":"10 mm","Best for":"Concrete, brick & solid block","Pack size":"10 pieces","Includes":"Nuts & washers fitted"}',
 480.00, NULL, 110, 'pack (10 pcs)', 'assets/img/products/anchor-bolts.svg', 0, 1),

(12, 3, 'Nylon Wall Plugs (100 pcs)', 'nylon-wall-plugs-100-pcs', 'BE-FX-003',
 'Universal nylon plugs with anti-rotation fins for secure fixing.',
 'Universal 8 mm nylon wall plugs with anti-rotation fins that grip plasterboard, brick, block and concrete. The split design expands evenly as the screw is driven, giving a secure hold without cracking brittle surfaces.\n\nSold in a handy resealable box of 100. Use with 4.5 – 5 mm screws for light to medium loads.',
 '{"Size":"8 mm","Material":"Impact-resistant nylon","Best for":"Concrete, brick & plasterboard","Screw size":"4.5 – 5 mm","Pack size":"100 pieces","Colour":"Blue"}',
 320.00, 400.00, 200, 'box (100 pcs)', 'assets/img/products/wall-plugs.svg', 0, 1),

(13, 4, '600×600 Porcelain Floor Tile', '600x600-porcelain-floor-tile', 'BE-TF-001',
 'Matte porcelain tile with a stone-look finish for floors and walls.',
 'A large-format glazed porcelain tile with a soft stone-look surface and a matte, slip-resistant finish. Rectified edges allow tight 2 mm joints for a clean, architectural floor in living rooms, corridors and shopfronts.\n\nEach piece covers 0.36 m². We recommend ordering 10% extra for cuts and wastage. Sold per piece.',
 '{"Size":"600 × 600 mm","Material":"Glazed porcelain","Finish":"Matte, slip-resistant","Thickness":"9.5 mm","Coverage":"0.36 m² per piece","Edges":"Rectified"}',
 1450.00, 1750.00, 420, 'piece', 'assets/img/products/floor-tile.svg', 1, 1),

(14, 4, 'Waterproof Tile Adhesive (20kg)', 'waterproof-tile-adhesive-20kg', 'BE-TF-002',
 'Polymer-modified cement adhesive for floors and wet areas.',
 'A C2TE polymer-modified cement adhesive for porcelain, ceramic and natural stone tiles. The waterproof formulation is suitable for bathrooms, kitchens, balconies and other wet areas, and the extended open time gives you room to work.\n\nMix with clean water to a smooth, trowelable consistency. One 20 kg bag covers approximately 4 – 5 m² with a 6 mm trowel.',
 '{"Weight":"20 kg","Classification":"C2TE polymer-modified","Coverage":"Approx. 4 – 5 m² per bag","Open time":"20 minutes","Suitable for":"Floors, walls & wet areas","Colour":"Grey"}',
 1150.00, NULL, 96, 'bag (20 kg)', 'assets/img/products/tile-adhesive.svg', 0, 1),

(15, 4, 'Neutral Cure Silicone Sealant', 'neutral-cure-silicone-sealant', 'BE-TF-003',
 'Low-odour, mould-resistant sealant for kitchens and bathrooms.',
 'A neutral-cure silicone sealant that sticks to glass, ceramic, aluminium, PVC and most painted surfaces without corroding mirrors or metal trims. The mould-resistant formula keeps joints around basins, showers and kitchen sinks looking clean for longer.\n\nSupplied in a 300 ml cartridge for use with a standard caulking gun.',
 '{"Volume":"300 ml","Type":"Neutral cure silicone","Colour":"White","Cure time":"24 hours (full)","Service temperature":"-40°C to 120°C","Use":"Interior & exterior"}',
 650.00, 750.00, 130, 'cartridge (300 ml)', 'assets/img/products/silicone-sealant.svg', 0, 1),

(16, 5, 'PTFE Thread Seal Tape', 'ptfe-thread-seal-tape', 'BE-SE-001',
 'High-density thread tape for leak-free plumbing joints.',
 'High-density PTFE tape that seals threaded joints on water, air and gas lines without hardening or cracking. The 0.1 mm tape conforms to rough threads and is clean and quick to apply — wrap two to three turns clockwise on male threads.\n\nRoll length 10 metres, width 12 mm. A must-have in every plumber’s tool bag.',
 '{"Width":"12 mm","Length":"10 m","Thickness":"0.1 mm","Material":"PTFE","Max temperature":"260°C","Colour":"White"}',
 90.00, 120.00, 400, 'roll', 'assets/img/products/ptfe-tape.svg', 0, 1),

(17, 5, 'Vented Safety Helmet', 'vented-safety-helmet', 'BE-SE-002',
 'Impact-resistant ABS hard hat with adjustable ratchet harness.',
 'A lightweight ABS safety helmet with ventilation slots for airflow on hot site days and a six-point ratchet harness for a secure, comfortable fit. The shell is impact-resistant and designed to meet EN 397 requirements.\n\nOne size fits most (52 – 64 cm head circumference). Ideal for construction crews, warehouse teams and site visitors.',
 '{"Material":"Impact-resistant ABS","Standard":"EN 397","Harness":"6-point ratchet suspension","Weight":"380 g","Adjustment":"52 – 64 cm","Colour":"BluEssentials Blue"}',
 850.00, 1100.00, 84, 'piece', 'assets/img/products/helmet.svg', 0, 1);
