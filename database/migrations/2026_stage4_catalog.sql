-- DaNang PC Stage 4: additive product catalog, technical specs and gallery images.

-- Safe to run on an existing catalog; fixed product IDs 25-60 are inserted only once.

INSERT IGNORE INTO brands (id, name, slug) VALUES

(16,'Western Digital','western-digital'),
(17,'Cooler Master','cooler-master'),
(18,'DeepCool','deepcool'),
(19,'HyperX','hyperx'),
(20,'Edifier','edifier'),
(21,'G.Skill','g-skill');

INSERT IGNORE INTO products (id, category_id, brand_id, name, sku, slug, price, sale_price, stock_quantity, thumbnail, short_description, description, is_featured, is_active, view_count) VALUES

(25,1,1,'CPU Intel Core i7-14700K 20 Nhân 28 Luồng Up To 5.6GHz','CPU-INTEL-14700K','cpu-intel-core-i7-14700k',10990000,10490000,18,'products/cpu.svg','Hiệu năng đa nhân mạnh cho gaming, dựng phim và xử lý tác vụ nặng.','<p>CPU Intel Core i7-14700K 20 Nhân 28 Luồng Up To 5.6GHz là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Hiệu năng đa nhân mạnh cho gaming, dựng phim và xử lý tác vụ nặng. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,80),
(26,1,2,'CPU AMD Ryzen 5 7600X 6 Nhân 12 Luồng Up To 5.3GHz','CPU-AMD-7600X','cpu-amd-ryzen-5-7600x',5790000,5390000,22,'products/cpu.svg','CPU AM5 cân bằng cho dàn máy gaming và làm việc hiệu quả.','<p>CPU AMD Ryzen 5 7600X 6 Nhân 12 Luồng Up To 5.3GHz là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>CPU AM5 cân bằng cho dàn máy gaming và làm việc hiệu quả. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,87),
(27,1,1,'CPU Intel Core Ultra 5 245K 14 Nhân Up To 5.2GHz','CPU-INTEL-U5-245K','cpu-intel-core-ultra-5-245k',8990000,8590000,14,'products/cpu.svg','Nền tảng desktop mới với hiệu suất cao và khả năng xử lý AI tích hợp.','<p>CPU Intel Core Ultra 5 245K 14 Nhân Up To 5.2GHz là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Nền tảng desktop mới với hiệu suất cao và khả năng xử lý AI tích hợp. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,94),
(28,2,3,'Mainboard ASUS TUF Gaming B760M-PLUS WIFI II DDR5','MAIN-ASUS-B760M-TUF-WIFI2','mainboard-asus-tuf-b760m-plus-wifi-ii',4590000,4290000,16,'products/mainboard.svg','Bo mạch chủ mATX bền bỉ, Wi-Fi tích hợp và hỗ trợ CPU Intel Core thế hệ mới.','<p>Mainboard ASUS TUF Gaming B760M-PLUS WIFI II DDR5 là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Bo mạch chủ mATX bền bỉ, Wi-Fi tích hợp và hỗ trợ CPU Intel Core thế hệ mới. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,101),
(29,2,5,'Mainboard Gigabyte B650 AORUS ELITE AX V2 DDR5 Wi-Fi 6E','MAIN-GIGABYTE-B650-AORUS-ELITE-AXV2','mainboard-gigabyte-b650-aorus-elite-ax-v2',5990000,5590000,13,'products/mainboard.svg','Nền tảng AM5 với cấp nguồn mạnh, nhiều khe M.2 và mạng không dây tốc độ cao.','<p>Mainboard Gigabyte B650 AORUS ELITE AX V2 DDR5 Wi-Fi 6E là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Nền tảng AM5 với cấp nguồn mạnh, nhiều khe M.2 và mạng không dây tốc độ cao. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,108),
(30,2,4,'Mainboard MSI PRO Z790-A MAX WIFI DDR5','MAIN-MSI-PRO-Z790A-MAX','mainboard-msi-pro-z790-a-max-wifi',6990000,6590000,11,'products/mainboard.svg','Mainboard ATX cho cấu hình Intel cao cấp, hỗ trợ Wi-Fi 7 và DDR5 tốc độ cao.','<p>Mainboard MSI PRO Z790-A MAX WIFI DDR5 là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Mainboard ATX cho cấu hình Intel cao cấp, hỗ trợ Wi-Fi 7 và DDR5 tốc độ cao. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,115),
(31,3,6,'RAM Corsair Vengeance 64GB (2x32GB) DDR5 6000MHz CL30 White','RAM-COR-VENGEANCE-64G-6000-W','ram-corsair-vengeance-64gb-ddr5-6000-white',5890000,5490000,20,'products/ram.svg','Kit RAM DDR5 dung lượng lớn, tản nhiệt nhôm trắng và hỗ trợ Intel XMP 3.0.','<p>RAM Corsair Vengeance 64GB (2x32GB) DDR5 6000MHz CL30 White là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Kit RAM DDR5 dung lượng lớn, tản nhiệt nhôm trắng và hỗ trợ Intel XMP 3.0. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,122),
(32,3,7,'RAM Kingston Fury Renegade 32GB (2x16GB) DDR5 6400MHz CL32','RAM-KST-RENEGADE-32G-6400','ram-kingston-fury-renegade-32gb-ddr5-6400',3490000,3190000,24,'products/ram.svg','Bộ nhớ hiệu năng cao với tản nhiệt nhôm và cấu hình ép xung Intel XMP.','<p>RAM Kingston Fury Renegade 32GB (2x16GB) DDR5 6400MHz CL32 là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Bộ nhớ hiệu năng cao với tản nhiệt nhôm và cấu hình ép xung Intel XMP. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,129),
(33,3,21,'RAM G.Skill Trident Z5 Neo RGB 32GB DDR5 6000MHz CL30','RAM-GSKILL-TRIDENT-Z5-NEO-32G','ram-gskill-trident-z5-neo-rgb-32gb',3690000,3390000,18,'products/ram.svg','RAM RGB tối ưu cho nền tảng AMD Ryzen, hỗ trợ AMD EXPO và đồng bộ ánh sáng.','<p>RAM G.Skill Trident Z5 Neo RGB 32GB DDR5 6000MHz CL30 là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>RAM RGB tối ưu cho nền tảng AMD Ryzen, hỗ trợ AMD EXPO và đồng bộ ánh sáng. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,136),
(34,4,3,'VGA ASUS Prime GeForce RTX 5070 12GB GDDR7 OC Edition','VGA-ASUS-PRIME-RTX5070-12G','vga-asus-prime-geforce-rtx-5070-12gb-oc',20990000,19990000,8,'products/vga.svg','Card đồ họa thế hệ mới cho gaming 2K, sáng tạo nội dung và ray tracing.','<p>VGA ASUS Prime GeForce RTX 5070 12GB GDDR7 OC Edition là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Card đồ họa thế hệ mới cho gaming 2K, sáng tạo nội dung và ray tracing. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,143),
(35,4,5,'VGA Gigabyte GeForce RTX 4060 Ti EAGLE OC 8GB GDDR6','VGA-GIGA-RTX4060TI-EAGLE-8G','vga-gigabyte-rtx-4060-ti-eagle-oc-8gb',11990000,11290000,10,'products/vga.svg','Card đồ họa nhỏ gọn với ba quạt WINDFORCE, phù hợp chơi game Full HD và 2K.','<p>VGA Gigabyte GeForce RTX 4060 Ti EAGLE OC 8GB GDDR6 là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Card đồ họa nhỏ gọn với ba quạt WINDFORCE, phù hợp chơi game Full HD và 2K. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,150),
(36,4,4,'VGA MSI GeForce RTX 5060 VENTUS 2X OC 8GB GDDR7','VGA-MSI-RTX5060-VENTUS-8G','vga-msi-geforce-rtx-5060-ventus-2x-8gb',9990000,9490000,12,'products/vga.svg','Thiết kế hai quạt gọn gàng, tối ưu nhiệt độ và hiệu năng cho gaming hiện đại.','<p>VGA MSI GeForce RTX 5060 VENTUS 2X OC 8GB GDDR7 là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Thiết kế hai quạt gọn gàng, tối ưu nhiệt độ và hiệu năng cho gaming hiện đại. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,157),
(37,5,16,'SSD WD Black SN850X 2TB M.2 NVMe PCIe 4.0','SSD-WD-SN850X-2TB','ssd-wd-black-sn850x-2tb-pcie-4',4490000,4190000,16,'products/storage.svg','SSD tốc độ cao cho gaming, tải dự án dung lượng lớn và khởi chạy ứng dụng nhanh.','<p>SSD WD Black SN850X 2TB M.2 NVMe PCIe 4.0 là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>SSD tốc độ cao cho gaming, tải dự án dung lượng lớn và khởi chạy ứng dụng nhanh. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,164),
(38,5,8,'SSD Samsung 990 EVO Plus 2TB M.2 NVMe PCIe 4.0','SSD-SAM-990-EVO-PLUS-2TB','ssd-samsung-990-evo-plus-2tb',3990000,3690000,19,'products/storage.svg','Ổ cứng NVMe dung lượng 2TB, phù hợp nâng cấp máy chơi game và máy sáng tạo nội dung.','<p>SSD Samsung 990 EVO Plus 2TB M.2 NVMe PCIe 4.0 là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Ổ cứng NVMe dung lượng 2TB, phù hợp nâng cấp máy chơi game và máy sáng tạo nội dung. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,171),
(39,5,7,'SSD Kingston KC3000 2TB M.2 PCIe 4.0 NVMe','SSD-KST-KC3000-2TB','ssd-kingston-kc3000-2tb-pcie-4',4290000,3990000,13,'products/storage.svg','Bộ nhớ hiệu năng cao chuẩn Gen 4, tản nhiệt graphene mỏng và bảo hành dài hạn.','<p>SSD Kingston KC3000 2TB M.2 PCIe 4.0 NVMe là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Bộ nhớ hiệu năng cao chuẩn Gen 4, tản nhiệt graphene mỏng và bảo hành dài hạn. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,178),
(40,6,6,'Nguồn Corsair RM850e 850W 80 Plus Gold Fully Modular ATX 3.1','PSU-COR-RM850E-850W','nguon-corsair-rm850e-850w-gold-atx31',3590000,3290000,14,'products/psu.svg','Nguồn chuẩn ATX 3.1, cáp modular gọn gàng và đầu cấp nguồn PCIe 5.1 cho VGA.','<p>Nguồn Corsair RM850e 850W 80 Plus Gold Fully Modular ATX 3.1 là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Nguồn chuẩn ATX 3.1, cáp modular gọn gàng và đầu cấp nguồn PCIe 5.1 cho VGA. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,185),
(41,6,3,'Nguồn ASUS TUF Gaming 750B 750W 80 Plus Bronze','PSU-ASUS-TUF-750B','nguon-asus-tuf-gaming-750b-750w',2190000,1990000,17,'products/psu.svg','Nguồn 750W ổn định với quạt bi kép và linh kiện đạt tiêu chuẩn độ bền TUF.','<p>Nguồn ASUS TUF Gaming 750B 750W 80 Plus Bronze là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Nguồn 750W ổn định với quạt bi kép và linh kiện đạt tiêu chuẩn độ bền TUF. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,192),
(42,6,17,'Nguồn Cooler Master MWE 650 Bronze V2 650W','PSU-CM-MWE650-BRONZE-V2','nguon-cooler-master-mwe-650-bronze-v2',1490000,1350000,23,'products/psu.svg','Nguồn phổ thông đáng tin cậy, quạt 120mm HDB và thiết kế cáp đen gọn gàng.','<p>Nguồn Cooler Master MWE 650 Bronze V2 650W là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Nguồn phổ thông đáng tin cậy, quạt 120mm HDB và thiết kế cáp đen gọn gàng. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,199),
(43,7,10,'Vỏ Case NZXT H6 Flow RGB Black Mid Tower','CASE-NZXT-H6-FLOW-RGB-BK','vo-case-nzxt-h6-flow-rgb-black',3590000,3290000,9,'products/case.svg','Case hai buồng độc đáo với mặt kính panorama và luồng gió hướng trực tiếp vào linh kiện.','<p>Vỏ Case NZXT H6 Flow RGB Black Mid Tower là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Case hai buồng độc đáo với mặt kính panorama và luồng gió hướng trực tiếp vào linh kiện. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,206),
(44,7,6,'Vỏ Case Corsair 4000D Airflow Black Mid Tower','CASE-COR-4000D-AIRFLOW-BK','vo-case-corsair-4000d-airflow-black',2390000,2190000,12,'products/case.svg','Mặt trước lưới thép thoáng khí, dễ lắp ráp và quản lý dây cho dàn PC gaming.','<p>Vỏ Case Corsair 4000D Airflow Black Mid Tower là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Mặt trước lưới thép thoáng khí, dễ lắp ráp và quản lý dây cho dàn PC gaming. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,213),
(45,7,3,'Vỏ Case ASUS Prime AP201 Mesh mATX Black','CASE-ASUS-PRIME-AP201-BK','vo-case-asus-prime-ap201-mesh-matx',1990000,1790000,10,'products/case.svg','Case mATX nhỏ gọn với lưới lọc bụi 360 độ và hỗ trợ tản nhiệt nước lớn.','<p>Vỏ Case ASUS Prime AP201 Mesh mATX Black là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Case mATX nhỏ gọn với lưới lọc bụi 360 độ và hỗ trợ tản nhiệt nước lớn. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,220),
(46,8,18,'Tản nhiệt khí DeepCool AK620 Digital Black Dual Tower','COOL-DEEPCOOL-AK620-DIGITAL','tan-nhiet-khi-deepcool-ak620-digital-black',1890000,1690000,15,'products/cooling.svg','Tản nhiệt hai tháp với màn hình trạng thái kỹ thuật số và hai quạt PWM 120mm.','<p>Tản nhiệt khí DeepCool AK620 Digital Black Dual Tower là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Tản nhiệt hai tháp với màn hình trạng thái kỹ thuật số và hai quạt PWM 120mm. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,227),
(47,8,11,'Tản nhiệt nước Thermalright Frozen Notte 360 ARGB Black','COOL-TR-FROZEN-NOTTE-360','tan-nhiet-nuoc-thermalright-frozen-notte-360-argb',1790000,1590000,12,'products/cooling.svg','AIO radiator 360mm cùng ba quạt ARGB, làm mát hiệu quả cho CPU đa nhân.','<p>Tản nhiệt nước Thermalright Frozen Notte 360 ARGB Black là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>AIO radiator 360mm cùng ba quạt ARGB, làm mát hiệu quả cho CPU đa nhân. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,234),
(48,8,11,'Bộ 3 quạt Thermalright TL-C12C-S 120mm ARGB PWM','COOL-TR-TL-C12C-S-3PACK','quat-case-thermalright-tl-c12c-s-3pack',390000,350000,30,'products/cooling.svg','Bộ ba quạt ARGB có thể đồng bộ bo mạch chủ, bổ sung luồng gió cho case.','<p>Bộ 3 quạt Thermalright TL-C12C-S 120mm ARGB PWM là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Bộ ba quạt ARGB có thể đồng bộ bo mạch chủ, bổ sung luồng gió cho case. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,241),
(49,9,4,'Màn hình MSI MAG 274QRF QD E2 27 inch QHD 180Hz Rapid IPS','MON-MSI-MAG-274QRF-QDE2','man-hinh-msi-mag-274qrf-qd-e2-27-qhd-180hz',7990000,7390000,8,'products/monitor.svg','Màn hình gaming QHD sắc nét, tấm nền Rapid IPS và dải màu rộng Quantum Dot.','<p>Màn hình MSI MAG 274QRF QD E2 27 inch QHD 180Hz Rapid IPS là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Màn hình gaming QHD sắc nét, tấm nền Rapid IPS và dải màu rộng Quantum Dot. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,248),
(50,9,12,'Màn hình LG UltraGear 24GS60F-B 24 inch Full HD 180Hz','MON-LG-24GS60F','man-hinh-lg-ultragear-24gs60f-24-fhd-180hz',3290000,2990000,13,'products/monitor.svg','Màn hình gaming Full HD 180Hz, hỗ trợ đồng bộ hình ảnh và giảm nhòe chuyển động.','<p>Màn hình LG UltraGear 24GS60F-B 24 inch Full HD 180Hz là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Màn hình gaming Full HD 180Hz, hỗ trợ đồng bộ hình ảnh và giảm nhòe chuyển động. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,255),
(51,10,13,'Bàn phím Logitech G515 LIGHTSPEED TKL Wireless Black','KB-LOG-G515-LIGHTSPEED-TKL','ban-phim-logitech-g515-lightspeed-tkl-wireless',3290000,2990000,10,'products/keyboard.svg','Bàn phím TKL low-profile kết nối không dây LIGHTSPEED và Bluetooth tiện dụng.','<p>Bàn phím Logitech G515 LIGHTSPEED TKL Wireless Black là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Bàn phím TKL low-profile kết nối không dây LIGHTSPEED và Bluetooth tiện dụng. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,262),
(52,10,14,'Bàn phím Razer BlackWidow V4 X Green Switch US Layout','KB-RAZER-BLACKWIDOW-V4X','ban-phim-razer-blackwidow-v4-x-green-switch',2990000,2690000,11,'products/keyboard.svg','Bàn phím cơ gaming với switch Razer Green, sáu phím macro và RGB Chroma.','<p>Bàn phím Razer BlackWidow V4 X Green Switch US Layout là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Bàn phím cơ gaming với switch Razer Green, sáu phím macro và RGB Chroma. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,269),
(53,11,13,'Chuột Logitech G502 X Plus Lightspeed RGB White','MOUSE-LOG-G502X-PLUS-W','chuot-logitech-g502-x-plus-lightspeed-white',3590000,3290000,9,'products/mouse.svg','Chuột gaming không dây với cảm biến HERO 25K, nút cuộn đa chế độ và RGB.','<p>Chuột Logitech G502 X Plus Lightspeed RGB White là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Chuột gaming không dây với cảm biến HERO 25K, nút cuộn đa chế độ và RGB. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,276),
(54,11,14,'Chuột Razer DeathAdder V3 HyperSpeed Wireless','MOUSE-RAZER-DA-V3-HS','chuot-razer-deathadder-v3-hyperspeed-wireless',2490000,2290000,14,'products/mouse.svg','Thiết kế công thái học nhẹ, cảm biến Focus X 26K và kết nối HyperSpeed.','<p>Chuột Razer DeathAdder V3 HyperSpeed Wireless là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Thiết kế công thái học nhẹ, cảm biến Focus X 26K và kết nối HyperSpeed. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,283),
(55,12,19,'Tai nghe HyperX Cloud III Wired Gaming Headset Black/Red','HEADSET-HYPERX-CLOUD-III','tai-nghe-hyperx-cloud-iii-wired-black-red',2190000,1990000,12,'products/headset.svg','Tai nghe gaming thoải mái với driver 53mm, âm thanh DTS và micro khử ồn.','<p>Tai nghe HyperX Cloud III Wired Gaming Headset Black/Red là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Tai nghe gaming thoải mái với driver 53mm, âm thanh DTS và micro khử ồn. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,290),
(56,12,15,'Tai nghe DareU EH416 RGB 7.1 USB Gaming Headset','HEADSET-DAREU-EH416-RGB','tai-nghe-dareu-eh416-rgb-71-usb',590000,490000,26,'products/headset.svg','Tai nghe gaming có đèn RGB, đệm tai êm và micro linh hoạt cho giao tiếp.','<p>Tai nghe DareU EH416 RGB 7.1 USB Gaming Headset là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Tai nghe gaming có đèn RGB, đệm tai êm và micro linh hoạt cho giao tiếp. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,297),
(57,13,13,'Loa Logitech Z407 Bluetooth 2.1 Wireless Speaker','SPEAKER-LOG-Z407-BT','loa-logitech-z407-bluetooth-21',2690000,2390000,8,'products/speaker.svg','Bộ loa 2.1 công suất 80W với núm điều khiển không dây và kết nối đa dạng.','<p>Loa Logitech Z407 Bluetooth 2.1 Wireless Speaker là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Bộ loa 2.1 công suất 80W với núm điều khiển không dây và kết nối đa dạng. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,304),
(58,13,20,'Loa Edifier R1280DBs Bluetooth Bookshelf Speaker','SPEAKER-EDIFIER-R1280DBS','loa-edifier-r1280dbs-bluetooth-bookshelf',2590000,2390000,7,'products/speaker.svg','Loa bookshelf stereo với Bluetooth, cổng optical và đầu ra subwoofer.','<p>Loa Edifier R1280DBs Bluetooth Bookshelf Speaker là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Loa bookshelf stereo với Bluetooth, cổng optical và đầu ra subwoofer. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',1,1,311),
(59,14,13,'Webcam Logitech Brio 500 Full HD 1080p Graphite','ACC-LOG-BRIO-500','webcam-logitech-brio-500-full-hd-1080p',2390000,2190000,10,'products/accessory.svg','Webcam họp trực tuyến Full HD với mic kép, tự động cân sáng và nắp che riêng tư.','<p>Webcam Logitech Brio 500 Full HD 1080p Graphite là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Webcam họp trực tuyến Full HD với mic kép, tự động cân sáng và nắp che riêng tư. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,318),
(60,14,14,'Giá treo chuột Razer Mouse Bungee V3 Chroma','ACC-RAZER-MOUSE-BUNGEE-V3','gia-treo-chuot-razer-mouse-bungee-v3-chroma',890000,790000,15,'products/accessory.svg','Giá giữ dây chuột chống rối với đế chống trượt và hiệu ứng Razer Chroma RGB.','<p>Giá treo chuột Razer Mouse Bungee V3 Chroma là lựa chọn phù hợp cho cấu hình PC hiện đại, kết hợp hiệu năng ổn định, khả năng tương thích tốt và thiết kế tối ưu.</p><p>Giá giữ dây chuột chống rối với đế chống trượt và hiệu ứng Razer Chroma RGB. Sản phẩm được kiểm tra trước khi giao, hỗ trợ tư vấn tương thích linh kiện và bảo hành chính hãng.</p>',0,1,325);

INSERT INTO product_specs (product_id, spec_name, spec_value, sort_order) SELECT seed.product_id, seed.spec_name, seed.spec_value, seed.sort_order FROM (

SELECT 25 AS product_id, 'Brand' AS spec_name, 'Intel' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 25 AS product_id, 'Socket' AS spec_name, 'LGA 1700' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 25 AS product_id, 'Nhân / luồng' AS spec_name, '20 nhân (8P+12E) / 28 luồng' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 25 AS product_id, 'Turbo' AS spec_name, '5.6 GHz' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 25 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 26 AS product_id, 'Brand' AS spec_name, 'AMD' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 26 AS product_id, 'Socket' AS spec_name, 'AM5' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 26 AS product_id, 'Nhân / luồng' AS spec_name, '6 nhân / 12 luồng' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 26 AS product_id, 'Turbo' AS spec_name, '5.3 GHz' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 26 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 27 AS product_id, 'Brand' AS spec_name, 'Intel' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 27 AS product_id, 'Socket' AS spec_name, 'LGA 1851' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 27 AS product_id, 'Nhân / luồng' AS spec_name, '14 nhân / 14 luồng' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 27 AS product_id, 'Turbo' AS spec_name, '5.2 GHz' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 27 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 28 AS product_id, 'Brand' AS spec_name, 'ASUS' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 28 AS product_id, 'Chipset / Socket' AS spec_name, 'Intel B760 / LGA 1700' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 28 AS product_id, 'Bộ nhớ' AS spec_name, '4 khe DDR5, tối đa 192GB' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 28 AS product_id, 'Kết nối' AS spec_name, 'Wi-Fi 6, 2.5Gb LAN' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 28 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 29 AS product_id, 'Brand' AS spec_name, 'Gigabyte' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 29 AS product_id, 'Chipset / Socket' AS spec_name, 'AMD B650 / AM5' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 29 AS product_id, 'Bộ nhớ' AS spec_name, '4 khe DDR5, tối đa 8000MHz OC' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 29 AS product_id, 'Kết nối' AS spec_name, 'Wi-Fi 6E, 2.5Gb LAN' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 29 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 30 AS product_id, 'Brand' AS spec_name, 'MSI' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 30 AS product_id, 'Chipset / Socket' AS spec_name, 'Intel Z790 / LGA 1700' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 30 AS product_id, 'Bộ nhớ' AS spec_name, '4 khe DDR5, tối đa 7800MHz OC' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 30 AS product_id, 'Kết nối' AS spec_name, 'Wi-Fi 7, 2.5Gb LAN' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 30 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 31 AS product_id, 'Brand' AS spec_name, 'Corsair' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 31 AS product_id, 'Dung lượng' AS spec_name, '64GB (2x32GB)' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 31 AS product_id, 'Tốc độ' AS spec_name, 'DDR5 6000MHz' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 31 AS product_id, 'Độ trễ' AS spec_name, 'CL30' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 31 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 32 AS product_id, 'Brand' AS spec_name, 'Kingston' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 32 AS product_id, 'Dung lượng' AS spec_name, '32GB (2x16GB)' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 32 AS product_id, 'Tốc độ' AS spec_name, 'DDR5 6400MHz' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 32 AS product_id, 'Độ trễ' AS spec_name, 'CL32' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 32 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 33 AS product_id, 'Brand' AS spec_name, 'G.Skill' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 33 AS product_id, 'Dung lượng' AS spec_name, '32GB (2x16GB)' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 33 AS product_id, 'Tốc độ' AS spec_name, 'DDR5 6000MHz' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 33 AS product_id, 'Độ trễ' AS spec_name, 'CL30, AMD EXPO' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 33 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 34 AS product_id, 'Brand' AS spec_name, 'ASUS' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 34 AS product_id, 'GPU / VRAM' AS spec_name, 'GeForce RTX 5070 / 12GB GDDR7' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 34 AS product_id, 'Giao tiếp' AS spec_name, 'PCIe 5.0' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 34 AS product_id, 'Cổng xuất hình' AS spec_name, '3x DisplayPort, 1x HDMI' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 34 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 35 AS product_id, 'Brand' AS spec_name, 'Gigabyte' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 35 AS product_id, 'GPU / VRAM' AS spec_name, 'GeForce RTX 4060 Ti / 8GB GDDR6' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 35 AS product_id, 'Giao tiếp' AS spec_name, 'PCIe 4.0 x8' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 35 AS product_id, 'Cổng xuất hình' AS spec_name, '2x DisplayPort, 2x HDMI' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 35 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 36 AS product_id, 'Brand' AS spec_name, 'MSI' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 36 AS product_id, 'GPU / VRAM' AS spec_name, 'GeForce RTX 5060 / 8GB GDDR7' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 36 AS product_id, 'Giao tiếp' AS spec_name, 'PCIe 5.0' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 36 AS product_id, 'Cổng xuất hình' AS spec_name, '3x DisplayPort, 1x HDMI' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 36 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 37 AS product_id, 'Brand' AS spec_name, 'Western Digital' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 37 AS product_id, 'Dung lượng' AS spec_name, '2TB M.2 2280' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 37 AS product_id, 'Giao tiếp' AS spec_name, 'PCIe Gen 4.0 x4 NVMe' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 37 AS product_id, 'Tốc độ đọc' AS spec_name, 'Lên đến 7300 MB/s' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 37 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 38 AS product_id, 'Brand' AS spec_name, 'Samsung' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 38 AS product_id, 'Dung lượng' AS spec_name, '2TB M.2 2280' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 38 AS product_id, 'Giao tiếp' AS spec_name, 'PCIe 4.0 x4 / NVMe' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 38 AS product_id, 'Tốc độ đọc' AS spec_name, 'Lên đến 7250 MB/s' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 38 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 39 AS product_id, 'Brand' AS spec_name, 'Kingston' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 39 AS product_id, 'Dung lượng' AS spec_name, '2TB M.2 2280' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 39 AS product_id, 'Giao tiếp' AS spec_name, 'PCIe Gen 4.0 x4 NVMe' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 39 AS product_id, 'Tốc độ đọc' AS spec_name, 'Lên đến 7000 MB/s' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 39 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 40 AS product_id, 'Brand' AS spec_name, 'Corsair' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 40 AS product_id, 'Công suất' AS spec_name, '850W' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 40 AS product_id, 'Hiệu suất' AS spec_name, '80 Plus Gold' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 40 AS product_id, 'Thiết kế' AS spec_name, 'Fully Modular, ATX 3.1' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 40 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 41 AS product_id, 'Brand' AS spec_name, 'ASUS' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 41 AS product_id, 'Công suất' AS spec_name, '750W' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 41 AS product_id, 'Hiệu suất' AS spec_name, '80 Plus Bronze' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 41 AS product_id, 'Làm mát' AS spec_name, 'Quạt 135mm công nghệ Axial' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 41 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 42 AS product_id, 'Brand' AS spec_name, 'Cooler Master' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 42 AS product_id, 'Công suất' AS spec_name, '650W' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 42 AS product_id, 'Hiệu suất' AS spec_name, '80 Plus Bronze' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 42 AS product_id, 'Quạt' AS spec_name, '120mm HDB' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 42 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 43 AS product_id, 'Brand' AS spec_name, 'NZXT' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 43 AS product_id, 'Kích thước' AS spec_name, 'Mid Tower' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 43 AS product_id, 'Mainboard hỗ trợ' AS spec_name, 'ATX, Micro-ATX, Mini-ITX' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 43 AS product_id, 'Quạt đi kèm' AS spec_name, '3 quạt RGB 120mm' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 43 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 44 AS product_id, 'Brand' AS spec_name, 'Corsair' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 44 AS product_id, 'Kích thước' AS spec_name, 'Mid Tower' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 44 AS product_id, 'Mainboard hỗ trợ' AS spec_name, 'ATX, Micro-ATX, Mini-ITX' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 44 AS product_id, 'Chiều dài VGA' AS spec_name, 'Tối đa 360mm' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 44 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 45 AS product_id, 'Brand' AS spec_name, 'ASUS' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 45 AS product_id, 'Kích thước' AS spec_name, 'Micro-ATX Mini Tower' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 45 AS product_id, 'Chiều dài VGA' AS spec_name, 'Tối đa 338mm' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 45 AS product_id, 'Radiator hỗ trợ' AS spec_name, 'Tối đa 360mm' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 45 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 46 AS product_id, 'Brand' AS spec_name, 'DeepCool' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 46 AS product_id, 'Loại tản nhiệt' AS spec_name, 'Khí, dual tower' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 46 AS product_id, 'Quạt' AS spec_name, '2x 120mm PWM' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 46 AS product_id, 'Tương thích' AS spec_name, 'Intel LGA1700, AMD AM5' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 46 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 47 AS product_id, 'Brand' AS spec_name, 'Thermalright' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 47 AS product_id, 'Radiator' AS spec_name, '360mm' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 47 AS product_id, 'Quạt' AS spec_name, '3x 120mm ARGB PWM' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 47 AS product_id, 'Tương thích' AS spec_name, 'Intel LGA1700, AMD AM5' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 47 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 48 AS product_id, 'Brand' AS spec_name, 'Thermalright' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 48 AS product_id, 'Kích thước' AS spec_name, '120 x 120 x 25mm' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 48 AS product_id, 'Tốc độ' AS spec_name, '1550 RPM ±10%' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 48 AS product_id, 'Kết nối' AS spec_name, '4-pin PWM, 3-pin ARGB' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 48 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 49 AS product_id, 'Brand' AS spec_name, 'MSI' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 49 AS product_id, 'Kích thước / độ phân giải' AS spec_name, '27 inch / 2560 x 1440' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 49 AS product_id, 'Tần số quét' AS spec_name, '180Hz' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 49 AS product_id, 'Tấm nền / phản hồi' AS spec_name, 'Rapid IPS / 1ms GtG' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 49 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 50 AS product_id, 'Brand' AS spec_name, 'LG' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 50 AS product_id, 'Kích thước / độ phân giải' AS spec_name, '24 inch / 1920 x 1080' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 50 AS product_id, 'Tần số quét' AS spec_name, '180Hz' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 50 AS product_id, 'Tấm nền / phản hồi' AS spec_name, 'IPS / 1ms MBR' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 50 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 51 AS product_id, 'Brand' AS spec_name, 'Logitech' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 51 AS product_id, 'Layout' AS spec_name, 'TKL 87 phím, low-profile' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 51 AS product_id, 'Kết nối' AS spec_name, 'LIGHTSPEED, Bluetooth, USB-C' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 51 AS product_id, 'Đèn nền' AS spec_name, 'LIGHTSYNC RGB' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 51 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 52 AS product_id, 'Brand' AS spec_name, 'Razer' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 52 AS product_id, 'Switch' AS spec_name, 'Razer Green Clicky' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 52 AS product_id, 'Layout' AS spec_name, 'US Full Size' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 52 AS product_id, 'Kết nối / đèn' AS spec_name, 'USB-C có dây / Razer Chroma RGB' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 52 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 53 AS product_id, 'Brand' AS spec_name, 'Logitech' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 53 AS product_id, 'Cảm biến' AS spec_name, 'HERO 25K' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 53 AS product_id, 'Độ phân giải' AS spec_name, '100 – 25.600 DPI' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 53 AS product_id, 'Kết nối' AS spec_name, 'LIGHTSPEED Wireless' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 53 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 54 AS product_id, 'Brand' AS spec_name, 'Razer' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 54 AS product_id, 'Cảm biến' AS spec_name, 'Focus X 26K Optical' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 54 AS product_id, 'Độ phân giải' AS spec_name, 'Tối đa 26.000 DPI' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 54 AS product_id, 'Kết nối' AS spec_name, 'Razer HyperSpeed Wireless' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 54 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 55 AS product_id, 'Brand' AS spec_name, 'HyperX' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 55 AS product_id, 'Driver' AS spec_name, '53mm angled drivers' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 55 AS product_id, 'Kết nối' AS spec_name, '3.5mm, USB-C, USB-A' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 55 AS product_id, 'Microphone' AS spec_name, 'Tháo rời, khử ồn' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 55 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 56 AS product_id, 'Brand' AS spec_name, 'DareU' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 56 AS product_id, 'Kết nối' AS spec_name, 'USB-A có dây' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 56 AS product_id, 'Âm thanh' AS spec_name, 'Virtual 7.1' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 56 AS product_id, 'Microphone' AS spec_name, 'Khử ồn, cần gập' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 56 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 57 AS product_id, 'Brand' AS spec_name, 'Logitech' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 57 AS product_id, 'Hệ thống' AS spec_name, '2.1, tổng công suất 80W' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 57 AS product_id, 'Kết nối' AS spec_name, 'Bluetooth, USB, 3.5mm' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 57 AS product_id, 'Điều khiển' AS spec_name, 'Núm không dây' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 57 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 58 AS product_id, 'Brand' AS spec_name, 'Edifier' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 58 AS product_id, 'Hệ thống' AS spec_name, '2.0 bookshelf, 42W RMS' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 58 AS product_id, 'Kết nối' AS spec_name, 'Bluetooth, Optical, Coaxial, RCA' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 58 AS product_id, 'Tính năng' AS spec_name, 'Đầu ra subwoofer' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 58 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 59 AS product_id, 'Brand' AS spec_name, 'Logitech' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 59 AS product_id, 'Độ phân giải' AS spec_name, 'Full HD 1080p 30fps' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 59 AS product_id, 'Kết nối' AS spec_name, 'USB-C' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 59 AS product_id, 'Tính năng' AS spec_name, 'Auto Light Correction, Privacy Shutter' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 59 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order
UNION ALL
SELECT 60 AS product_id, 'Brand' AS spec_name, 'Razer' AS spec_value, 1 AS sort_order
UNION ALL
SELECT 60 AS product_id, 'Chất liệu' AS spec_name, 'Thép lò xo, đế chống trượt' AS spec_value, 2 AS sort_order
UNION ALL
SELECT 60 AS product_id, 'Tính năng' AS spec_name, 'Quản lý dây chuột' AS spec_value, 3 AS sort_order
UNION ALL
SELECT 60 AS product_id, 'Đèn nền' AS spec_name, 'Razer Chroma RGB' AS spec_value, 4 AS sort_order
UNION ALL
SELECT 60 AS product_id, 'Warranty' AS spec_name, '36 months' AS spec_value, 5 AS sort_order) seed WHERE NOT EXISTS (SELECT 1 FROM product_specs ps WHERE ps.product_id=seed.product_id AND ps.spec_name=seed.spec_name);

INSERT INTO product_specs (product_id, spec_name, spec_value, sort_order) SELECT p.id, 'Brand', COALESCE(b.name, 'DaNang PC'), 1 FROM products p LEFT JOIN brands b ON b.id=p.brand_id WHERE p.id BETWEEN 1 AND 24 AND NOT EXISTS (SELECT 1 FROM product_specs ps WHERE ps.product_id=p.id AND ps.spec_name='Brand');

INSERT INTO product_specs (product_id, spec_name, spec_value, sort_order) SELECT p.id, 'SKU', p.sku, 99 FROM products p WHERE p.id BETWEEN 1 AND 24 AND NOT EXISTS (SELECT 1 FROM product_specs ps WHERE ps.product_id=p.id AND ps.spec_name='SKU');

INSERT INTO product_specs (product_id, spec_name, spec_value, sort_order) SELECT p.id, 'Warranty', '36 months', 100 FROM products p WHERE p.id BETWEEN 1 AND 24 AND NOT EXISTS (SELECT 1 FROM product_specs ps WHERE ps.product_id=p.id AND ps.spec_name='Warranty');

INSERT INTO product_images (product_id, image_url, sort_order) SELECT p.id, CONCAT('products/', CASE p.category_id WHEN 1 THEN 'cpu' WHEN 2 THEN 'mainboard' WHEN 3 THEN 'ram' WHEN 4 THEN 'vga' WHEN 5 THEN 'storage' WHEN 6 THEN 'psu' WHEN 7 THEN 'case' WHEN 8 THEN 'cooling' WHEN 9 THEN 'monitor' WHEN 10 THEN 'keyboard' WHEN 11 THEN 'mouse' WHEN 12 THEN 'headset' WHEN 13 THEN 'speaker' ELSE 'accessory' END, '-detail.svg'), 1 FROM products p WHERE p.id BETWEEN 1 AND 60 AND NOT EXISTS (SELECT 1 FROM product_images pi WHERE pi.product_id=p.id AND pi.image_url=CONCAT('products/', CASE p.category_id WHEN 1 THEN 'cpu' WHEN 2 THEN 'mainboard' WHEN 3 THEN 'ram' WHEN 4 THEN 'vga' WHEN 5 THEN 'storage' WHEN 6 THEN 'psu' WHEN 7 THEN 'case' WHEN 8 THEN 'cooling' WHEN 9 THEN 'monitor' WHEN 10 THEN 'keyboard' WHEN 11 THEN 'mouse' WHEN 12 THEN 'headset' WHEN 13 THEN 'speaker' ELSE 'accessory' END, '-detail.svg'));
