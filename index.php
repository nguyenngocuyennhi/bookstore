<?php
session_start();
$books = [
 ['id'=>1,'title'=>'Đắc Nhân Tâm','author'=>'Dale Carnegie','category'=>'Kỹ năng sống','price'=>89000,'old'=>120000,'tag'=>'Bán chạy','image'=>'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=600'],
 ['id'=>2,'title'=>'Nhà Giả Kim','author'=>'Paulo Coelho','category'=>'Văn học','price'=>76000,'old'=>99000,'tag'=>'Nổi bật','image'=>'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=600'],
 ['id'=>3,'title'=>'Tuổi Trẻ Đáng Giá Bao Nhiêu','author'=>'Rosie Nguyễn','category'=>'Phát triển bản thân','price'=>85000,'old'=>110000,'tag'=>'Yêu thích','image'=>'https://images.unsplash.com/photo-1519682337058-a94d519337bc?w=600'],
 ['id'=>4,'title'=>'Tư Duy Nhanh Và Chậm','author'=>'Daniel Kahneman','category'=>'Tâm lý học','price'=>145000,'old'=>180000,'tag'=>'Mới','image'=>'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=600'],
 ['id'=>5,'title'=>'Cây Cam Ngọt Của Tôi','author'=>'José Mauro de Vasconcelos','category'=>'Văn học','price'=>79000,'old'=>95000,'tag'=>'Bán chạy','image'=>'https://images.unsplash.com/photo-1516979187457-637abe4f9353?w=600'],
 ['id'=>6,'title'=>'Đi Tìm Lẽ Sống','author'=>'Viktor E. Frankl','category'=>'Tâm lý học','price'=>92000,'old'=>115000,'tag'=>'Gợi ý','image'=>'https://images.unsplash.com/photo-1513001900722-370f803f498d?w=600'],
];
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$cartCount = array_sum($_SESSION['cart']);
function money($n){ return number_format($n,0,',','.').'đ'; }
$q = trim($_GET['q'] ?? '');
$category = $_GET['category'] ?? '';
$filtered = array_filter($books, fn($b)=> (!$q || mb_stripos($b['title'],$q)!==false || mb_stripos($b['author'],$q)!==false) && (!$category || $b['category']===$category));
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>BookNest - Nhà sách trực tuyến</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<div class="topbar">Miễn phí vận chuyển cho đơn hàng từ 300.000đ <span>Hotline: 1900 6868</span></div>
<header class="header"><a class="logo" href="index.php"><span class="logo-mark">B</span> BookNest<span class="dot">.</span></a>
<form class="search" method="get"><input name="q" value="<?=htmlspecialchars($q)?>" placeholder="Tìm tên sách, tác giả..."><button>⌕</button></form>
<nav><a href="index.php">Trang chủ</a><a href="#books">Sách</a><a href="#about">Giới thiệu</a><a class="cart-link" href="cart.php">Giỏ hàng <b><?=$cartCount?></b></a></nav></header>
<main>
<section class="hero"><div class="hero-copy"><span class="eyebrow">KHÔNG GIAN CỦA TRI THỨC</span><h1>Mỗi cuốn sách<br>mở ra một <em>thế giới.</em></h1><p>Khám phá những cuốn sách truyền cảm hứng, nuôi dưỡng tư duy và đồng hành cùng hành trình phát triển của bạn.</p><a class="btn" href="#books">Khám phá ngay <span>→</span></a><div class="hero-note">✦ Hơn 10.000 đầu sách được tuyển chọn</div></div><div class="hero-art"><div class="sun"></div><div class="book-stack"><div class="book b1">THE<br>POWER<br>OF NOW</div><div class="book b2">READ<br>MORE<br>LIVE MORE</div><div class="book b3">IDEAS<br>THAT<br>MATTER</div></div><div class="round-note">READ<br> & GROW</div></div></section>
<section class="benefits"><div>📦 <span><b>Giao hàng nhanh</b><small>Toàn quốc 2–4 ngày</small></span></div><div>🛡️ <span><b>Sách chính hãng</b><small>Cam kết chất lượng</small></span></div><div>↩️ <span><b>Đổi trả dễ dàng</b><small>Trong vòng 7 ngày</small></span></div><div>♡ <span><b>Ưu đãi thành viên</b><small>Tích điểm mỗi đơn hàng</small></span></div></section>
<section class="section" id="books"><div class="section-head"><div><span class="eyebrow">TỦ SÁCH BOOKNEST</span><h2>Sách được yêu thích</h2><p>Những lựa chọn đáng đọc dành cho bạn.</p></div><a class="text-link" href="index.php#books">Xem tất cả →</a></div>
<div class="filters"><a class="<?=!$category?'active':''?>" href="index.php#books">Tất cả</a><?php foreach(array_unique(array_column($books,'category')) as $c):?><a class="<?=$category===$c?'active':''?>" href="?category=<?=urlencode($c)?>#books"><?=htmlspecialchars($c)?></a><?php endforeach;?></div>
<div class="book-grid"><?php foreach($filtered as $b):?><article class="book-card"><a class="cover" href="detail.php?id=<?=$b['id']?>"><img src="<?=$b['image']?>" alt="<?=htmlspecialchars($b['title'])?>"><span class="tag"><?=$b['tag']?></span></a><div class="book-info"><small><?=$b['category']?></small><h3><a href="detail.php?id=<?=$b['id']?>"><?=htmlspecialchars($b['title'])?></a></h3><p><?=$b['author']?></p><div class="price"><?=money($b['price'])?> <del><?=money($b['old'])?></del></div><form method="post" action="cart.php"><input type="hidden" name="id" value="<?=$b['id']?>"><button class="add-btn" name="add">＋ Thêm vào giỏ</button></form></div></article><?php endforeach;?></div>
<?php if(!$filtered):?><p class="empty">Không tìm thấy sách phù hợp.</p><?php endif;?></section>
<section class="quote" id="about"><span>“</span><p>Đọc sách là cách để sống thêm hàng nghìn cuộc đời khác nhau.</p><small>BOOKNEST — READ MORE, BE MORE</small></section>
</main><footer><a class="logo" href="index.php"><span class="logo-mark">B</span> BookNest<span class="dot">.</span></a><p>Nuôi dưỡng thói quen đọc, mở rộng thế giới của bạn.</p><small>© <?=date('Y')?> BookNest. Website thực hành PHP.</small></footer>
</body></html>