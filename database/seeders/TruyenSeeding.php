<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TruyenSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('truyens')->delete();
        DB::table('truyens')->truncate();
        DB::table('truyens')->insert([
            [
                'id_the_loai' => 1,
                'ten_truyen' => 'One Piece',
                'slug_truyen' => Str::slug('One Piece', '-'),
                // One Piece Vol 1 ISBN (English): 9781421536255
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781421536255-L.jpg',
                'tac_gia' => 'Eiichiro Oda',
                'mo_ta' => 'Hành trình của Luffy trở thành Vua Hải Tặc.',
                'nam_phat_hanh' => '1997',
                'tinh_trang' => 1,
            ],
            [
                'id_the_loai' => 1,
                'ten_truyen' => 'Dragon Ball',
                'slug_truyen' => Str::slug('Dragon Ball', '-'),
                // Dragon Ball Vol 1 ISBN: 9781421520605
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781421520605-L.jpg',
                'tac_gia' => 'Akira Toriyama',
                'mo_ta' => 'Hành trình Son Goku truy tìm Ngọc Rồng.',
                'nam_phat_hanh' => '1984',
                'tinh_trang' => 0,
            ],

            [
                'id_the_loai' => 2,
                'ten_truyen' => 'Attack on Titan',
                'slug_truyen' => Str::slug('Attack on Titan', '-'),
                // Attack on Titan Vol 1 ISBN: 9781612620244
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781612620244-L.jpg',
                'tac_gia' => 'Hajime Isayama',
                'mo_ta' => 'Cuộc chiến sinh tồn với Titan khổng lồ.',
                'nam_phat_hanh' => '2009',
                'tinh_trang' => 0,
            ],
            [
                'id_the_loai' => 2,
                'ten_truyen' => 'Fullmetal Alchemist',
                'slug_truyen' => Str::slug('Fullmetal Alchemist', '-'),
                // Fullmetal Alchemist Vol 1 ISBN: 9781591169208
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781591169208-L.jpg',
                'tac_gia' => 'Hiromu Arakawa',
                'mo_ta' => 'Hai anh em Elric tìm Hòn đá Triết gia.',
                'nam_phat_hanh' => '2001',
                'tinh_trang' => 0,
            ],

            [
                'id_the_loai' => 3,
                'ten_truyen' => 'Gintama',
                'slug_truyen' => Str::slug('Gintama', '-'),
                // Gintama Vol 1 ISBN: 9781421506739
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781421506739-L.jpg',
                'tac_gia' => 'Hideaki Sorachi',
                'mo_ta' => 'Những câu chuyện hài hước về samurai Gintoki.',
                'nam_phat_hanh' => '2003',
                'tinh_trang' => 0,
            ],
            [
                'id_the_loai' => 3,
                'ten_truyen' => 'Nichijou',
                'slug_truyen' => Str::slug('Nichijou', '-'),
                // Nichijou Vol 1 ISBN: 9781942993351
                'hinh_anh' => 'https://images-na.ssl-images-amazon.com/images/I/81L3faipSQL.jpg',
                'tac_gia' => 'Keiichi Arawi',
                'mo_ta' => 'Những câu chuyện đời thường nhưng cực kỳ hài hước.',
                'nam_phat_hanh' => '2006',
                'tinh_trang' => 0,
            ],

            [
                'id_the_loai' => 4,
                'ten_truyen' => 'Kimi ni Todoke',
                'slug_truyen' => Str::slug('Kimi ni Todoke', '-'),
                // Kimi ni Todoke Vol 1 ISBN: 9781421527550
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781421527550-L.jpg',
                'tac_gia' => 'Karuho Shiina',
                'mo_ta' => 'Câu chuyện tình cảm trong sáng của Sawako.',
                'nam_phat_hanh' => '2006',
                'tinh_trang' => 0,
            ],
            [
                'id_the_loai' => 4,
                'ten_truyen' => 'Lovely Complex',
                'slug_truyen' => Str::slug('Lovely Complex', '-'),
                // Lovely Complex Vol 1 ISBN: 9781421513430
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781421513430-L.jpg',
                'tac_gia' => 'Aya Nakahara',
                'mo_ta' => 'Cặp đôi chênh lệch chiều cao hài hước, lãng mạn.',
                'nam_phat_hanh' => '2001',
                'tinh_trang' => 0,
            ],

            [
                'id_the_loai' => 5,
                'ten_truyen' => 'Uzumaki',
                'slug_truyen' => Str::slug('Uzumaki', '-'),
                // Uzumaki 3-in-1 ISBN: 9781421561325
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781421561325-L.jpg',
                'tac_gia' => 'Junji Ito',
                'mo_ta' => 'Thị trấn bị ám bởi những vòng xoáy kinh hoàng.',
                'nam_phat_hanh' => '1998',
                'tinh_trang' => 0,
            ],
            [
                'id_the_loai' => 5,
                'ten_truyen' => 'Another',
                'slug_truyen' => Str::slug('Another', '-'),
                // Another light novel ISBN: 9780316401654
                'hinh_anh' => 'https://upload.wikimedia.org/wikipedia/vi/a/a2/Another_DVD_boxset_cover.jpg',
                'tac_gia' => 'Yukito Ayatsuji',
                'mo_ta' => 'Lớp học bị nguyền rủa với những cái chết bí ẩn.',
                'nam_phat_hanh' => '2009',
                'tinh_trang' => 0,
            ],

            [
                'id_the_loai' => 6,
                'ten_truyen' => 'Detective Conan',
                'slug_truyen' => Str::slug('Detective Conan', '-'),
                // Case Closed Vol 1 (Detective Conan) ISBN: 9781591163275
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781591163275-L.jpg',
                'tac_gia' => 'Gosho Aoyama',
                'mo_ta' => 'Thám tử nhí Conan và các vụ án bí ẩn.',
                'nam_phat_hanh' => '1994',
                'tinh_trang' => 1,
            ],
            [
                'id_the_loai' => 6,
                'ten_truyen' => 'Death Note',
                'slug_truyen' => Str::slug('Death Note', '-'),
                // Death Note Vol 1 ISBN: 9781421501680
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781421501680-L.jpg',
                'tac_gia' => 'Tsugumi Ohba & Takeshi Obata',
                'mo_ta' => 'Cuộc đấu trí giữa Kira và L.',
                'nam_phat_hanh' => '2003',
                'tinh_trang' => 0,
            ],

            [
                'id_the_loai' => 7,
                'ten_truyen' => 'Ghost in the Shell',
                'slug_truyen' => Str::slug('Ghost in the Shell', '-'),
                // Ghost in the Shell ISBN: 9781935429036
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781935429036-L.jpg',
                'tac_gia' => 'Masamune Shirow',
                'mo_ta' => 'Thế giới cyberpunk hòa trộn con người và máy móc.',
                'nam_phat_hanh' => '1989',
                'tinh_trang' => 0,
            ],
            [
                'id_the_loai' => 7,
                'ten_truyen' => 'Akira',
                'slug_truyen' => Str::slug('Akira', '-'),
                // Akira Vol 1 ISBN: 9781935429005
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781935429005-L.jpg',
                'tac_gia' => 'Katsuhiro Otomo',
                'mo_ta' => 'Neo-Tokyo và những bí ẩn siêu năng lực.',
                'nam_phat_hanh' => '1982',
                'tinh_trang' => 0,
            ],

            [
                'id_the_loai' => 8,
                'ten_truyen' => 'Record of Ragnarok',
                'slug_truyen' => Str::slug('Record of Ragnarok', '-'),
                // Record of Ragnarok Vol 1 ISBN: 9781974727862
                'hinh_anh' => 'https://i5.walmartimages.com/seo/Record-of-Ragnarok-Record-of-Ragnarok-Vol-1-Series-1-Paperback-9781974727865_8ff50811-4b90-4671-8f4a-e6319e37e16b.c8d4786385ce889f77473f22895d1691.jpeg',
                'tac_gia' => 'Shinya Umemura, Takumi Fukui',
                'mo_ta' => 'Trận chiến định mệnh giữa thần và con người.',
                'nam_phat_hanh' => '2017',
                'tinh_trang' => 1,
            ],
            [
                'id_the_loai' => 8,
                'ten_truyen' => 'Saint Seiya',
                'slug_truyen' => Str::slug('Saint Seiya', '-'),
                // Saint Seiya Vol 1 ISBN:9781569319208
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781569319208-L.jpg',
                'tac_gia' => 'Masami Kurumada',
                'mo_ta' => 'Thánh Đấu Sĩ bảo vệ Nữ thần Athena.',
                'nam_phat_hanh' => '1986',
                'tinh_trang' => 0,
            ],

            [
                'id_the_loai' => 9,
                'ten_truyen' => 'Your Lie in April',
                'slug_truyen' => Str::slug('Your Lie in April', '-'),
                // Your Lie in April Vol 1 ISBN: 9781935548706
                'hinh_anh' => 'https://m.media-amazon.com/images/M/MV5BZGMyYmFmNzgtMWQ4NS00MWE2LTg4YmEtZGY1MTBiODE0YmE5XkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg',
                'tac_gia' => 'Naoshi Arakawa',
                'mo_ta' => 'Câu chuyện âm nhạc và tình yêu đầy cảm động.',
                'nam_phat_hanh' => '2011',
                'tinh_trang' => 0,
            ],
            [
                'id_the_loai' => 9,
                'ten_truyen' => 'Ao Haru Ride',
                'slug_truyen' => Str::slug('Ao Haru Ride', '-'),
                // Ao Haru Ride Vol 1 ISBN: 9781974702654
                'hinh_anh' => 'https://m.media-amazon.com/images/I/81qU4VPBFQL._SL1500_.jpg',
                'tac_gia' => 'Io Sakisaka',
                'mo_ta' => 'Thanh xuân và mối tình đầu lãng mạn.',
                'nam_phat_hanh' => '2011',
                'tinh_trang' => 0,
            ],

            [
                'id_the_loai' => 10,
                'ten_truyen' => 'Bleach',
                'slug_truyen' => Str::slug('Bleach', '-'),
                // Bleach Vol 1 ISBN: 9781591164418
                'hinh_anh' => 'https://covers.openlibrary.org/b/isbn/9781591164418-L.jpg',
                'tac_gia' => 'Tite Kubo',
                'mo_ta' => 'Ichigo và cuộc chiến chống Hollow.',
                'nam_phat_hanh' => '2001',
                'tinh_trang' => 0,
            ],
            [
                'id_the_loai' => 10,
                'ten_truyen' => 'Jujutsu Kaisen',
                'slug_truyen' => Str::slug('Jujutsu Kaisen', '-'),
                // Jujutsu Kaisen Vol 1 ISBN: 9781974705396
                'hinh_anh' => 'https://images.spiderum.com/sp-images/bce5675087e711ee9df11fcde34b16ee.png',
                'tac_gia' => 'Gege Akutami',
                'mo_ta' => 'Cuộc chiến với lời nguyền trong thế giới siêu nhiên.',
                'nam_phat_hanh' => '2018',
                'tinh_trang' => 1,
            ]
        ]);
    }
}
