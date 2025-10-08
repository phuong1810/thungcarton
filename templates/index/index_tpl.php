<?php if(count($gialuonre)){ ?>
    <div class="wrap-gialuonre">
        <div class="wrap-content">
            <div class="ttl-giare">GIÁ LUÔN RẺ</div>
            <ul class="gialuonre">
                <?php foreach ($gialuonre as $k=>$v) { ?>
                    <li class="it-gialuonre">
                        <div class="ttl"><?=$v['name'.$lang]?></div>
                        <div class="desc"><?=$v['desc'.$lang]?></div>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
<?php } ?>
<?php if(count($bandangcantim)){ ?>
    <div class="wrap-bandangcantim">
        <div class="wrap-content">
            <div class="ttl-bandangcantim">Bạn Đang Cần Tìm?</div>
            <ul class="bandangcantim row">
                <?php foreach ($bandangcantim as $k=>$v) { ?>
                    <li class="col-4 col-md-4">
                        <a class="it-bandangcantim" href="<?=$v['link']?>">
                            <div class="img-thumb">
                                <span class="scale-img">
                                    <?= $func->getImage(['class' => 'w-100', 'sizes' => '405x269x1', 'upload' => UPLOAD_NEWS_L, 'image' => $v['photo'], 'alt' => $v['name' . $lang]]) ?>
                                </span>
                            </div>
                            <h3 class="ttl"><?=$v['name'.$lang]?></h3>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
<?php } ?>
<?php if(count($quytrinh)){ ?>
<div class="wrap-quytrinh">
    <div class="wrap-content">
        <div class="ttl-quytrinh">
            <h2 class="ttl">Quy Trình Đặt Sản Xuất</h2>
            <p class="ttl-desc">THÙNG CARTON THEO YÊU CẦU</p>
        </div>
        <div class="box-quytrinh">
            <?php foreach ($quytrinh as $key => $v) { ?>
                <div class="item-quytrinh col-12 col-sm-12 col-md-6 col-lg-4">
                    <div class="_img">
                        <?= $func->getImage(['class' => 'w-100', 'sizes' => '150x150x1', 'upload' => UPLOAD_NEWS_L, 'image' => $v['photo'], 'alt' => $v['name' . $lang]]) ?>
                    </div>
                    <div class="_content">
                        <h3><?=$v['name'.$lang]?></h3>
                        <p><?=$v['desc'.$lang]?></p>
                    </div>
                </div>
            <?php } ?>
            <div class="clear"></div>
        </div>
    </div>
</div>
<?php } ?>
<?php if(count($banner)){ ?>
<a class="wrap-banner" href="<?=$banner['link']?>">
    <?= $func->getImage(['class' => 'w-100', 'sizes' => '', 'upload' => UPLOAD_PHOTO_L, 'image' => $banner['photo'], 'alt' => 'banner']) ?>
</a>
<?php } ?>
<?php if(count($spnb)){ ?>
<div class="wrap-spnb">
    <div class="wrap-content">
        <div class="title-global">
            <h2 class="ttl"><span>MẪU THÙNG CARTON NỔI BẬT CÓ SẴN</span></h2>
        </div>
        <div class="row product-lst">
            <?php foreach ($spnb as $k => $v) { ?>
                <div class="col-6 col-sm-6 col-md-3">
                    <div class="box-product">
                        <div class="product">
                            <div class="text-decoration-none">
                                <p class="pic-product scale-img">
                                    <a class="scale-img" href="<?= $v[$sluglang] ?>" title="<?= $v['name' . $lang] ?>">
                                        <?= $func->getImage(['sizes' => '256x242x1', 'isWatermark' => false, 'prefix' => 'product', 'upload' => UPLOAD_PRODUCT_L, 'image' => $v['photo'], 'alt' => $v['name' . $lang]]) ?>
                                    </a>
                                </p>
                                <h3 class="name-product text-split">
                                    <a href="<?= $v[$sluglang] ?>" title="<?= $v['name' . $lang] ?> "><?= $v['name' . $lang] ?> </a>
                                </h3>
                                <p class="price-product">
                                    <?php if ($v['discount']) { ?>
                                        <span class="price-new"><?= $func->formatMoney($v['sale_price']) ?></span><span class="plus">-</span>
                                        <span class="price-old"><?= $func->formatMoney($v['regular_price']) ?></span>
                                    <?php } else { ?>
                                        <span class="price-new"><?= ($v['regular_price']) ? $func->formatMoney($v['regular_price']) : lienhe ?></span>
                                    <?php } ?>
                                </p>
                                <div class="baogia-product" data-toggle="modal" data-target=".modalbaogia"><span>Nhận báo giá</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<?php } ?>
<?php if(count($visao)){ ?>
    <div class="wrap-visao">
        <div class="wrap-content">
            <div class="box-visao">
                <div class="top-visao row">
                    <div class=" col-12 col-sm-6 col-md-5">
                        <div class="ttl-visao">VÌ SAO <br>CHỌN CHÚNG TÔI?</div>
                        <a class="btn-visao" href="gioi-thieu">Xem Chi Tiết >></a>
                    </div>
                    <div class="desc-visao col-12 col-sm-6 col-md-7"><?=$optsetting['cauhoi']?></div>
                </div>
                <div class="visao">
                    <ul class="row">
                        <?php foreach ($visao as $k=>$v) { ?>
                            <li class="col-6 col-sm-6 col-md-3 it-visao2">
                                <a class="it-visao" href="<?=$v['link']?>">
                                    <div class="img-thumb">
                                        <span class="">
                                            <?= $func->getImage(['class' => '', 'sizes' => '75x75x1', 'upload' => UPLOAD_NEWS_L, 'image' => $v['photo'], 'alt' => $v['name' . $lang]]) ?>
                                        </span>
                                    </div>
                                    <h3 class="ttl"><?=$v['name'.$lang]?></h3>
                                    <p class="desc">
                                        <?=$v['desc'.$lang]?>
                                        <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="17" cy="17" r="17" fill="#FFCC0B"/>
                                        <path d="M25 17L20 14.1132V19.8868L25 17ZM9 17V17.5H20.5V17V16.5H9V17Z" fill="white"/>
                                        </svg>

                                    </p>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<div class="wrap-dktuvan">
    <div class="wrap-content">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-6 col-right">
                <ul class="tt-dktuvan">
                    <li class="ic-dktuvan01">Địa chỉ: <?=$optsetting['address']?></li>
                    <li class="ic-dktuvan02">Điện thoại: <?=$optsetting['hotline']?></li>
                    <li class="ic-dktuvan03">Email: <?=$optsetting['email']?></li>
                </ul>
                <ul class="tt-dktuvan02">
                    <li>
                        <a href="https://zalo.me/<?= $func->parsePhone($optsetting['zalo']) ?>"> <img src="assets/images/img-info01.jpg" alt=""></a>
                    </li>
                    <li>
                        <a href="tel:<?= $func->parsePhone($optsetting['hotline']) ?>"> <img src="assets/images/img-info02.jpg" alt=""></a>
                    </li>
                    <li>
                        <a href="<?= $optsetting['fanpage'] ?>"> <img src="assets/images/img-info02.jpg" alt=""></a>
                    </li>
                </ul>

            </div>
            <div class="col-12 col-sm-12 col-md-6 col-left">
                <div class="name-dktuvan">Đăng ký tư vấn báo giá</div>
                <div class="desc-dktuvan">Nhập thông tin vào form để chúng tôi liên hệ báo giá sớm nhất ngay hôm nay</div>
                <form class="form-tuvan validation-tuvan" novalidate method="post" action="" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="col-12 col-md-6 tuvan-input">
                            <label>Họ và tên</label>
                            <input type="text" class="form-control" id="name-tuvan" name="dataTuvan[name]" placeholder="Họ và tên">
                        </div>
                        <div class="col-12 col-md-6 tuvan-input">
                            <label>Số điện thoại</label>
                            <input type="text" class="form-control" id="phone-tuvan" name="dataTuvan[phone]" placeholder="Số điện thoại">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-12 col-md-6 tuvan-input">
                            <label>Email</label>
                            <input type="email" class="form-control" id="email-tuvan" name="dataTuvan[email]" placeholder="Email" required />
                            <div class="invalid-feedback"><?= vuilongnhapdiachiemail ?></div>
                        </div>
                        <div class="col-12 col-md-6 tuvan-input">
                            <label>Chọn sản phẩm</label>
                            <select id="dichvu" class="form-control" name="dataTuvan[dichvu]">
                                <option value="">-- Sản phẩm quan tâm --</option>
                                <option value="Thùng Carton">Thùng Carton</option>
                                <option value="In Thùng Carton">In Thùng Carton</option>
                                <option value="Thùng Carton Cán Màng">Thùng Carton Cán Màng</option>
                                <?php foreach($dichvu as $v) {?>
                                    <option value="<?= $v['name' . $lang] ?>"><?= $v['name' . $lang] ?></option>
                                <?php } ?>
                            </select>
                            <div class="invalid-feedback"><?= vuilongnhapdiachiemail ?></div>
                        </div>
                    </div>
                    <div class="tuvan-input">
                        <label>Nội dung</label>
                        <textarea class="form-control" id="content-tuvan" name="dataTuvan[content]" placeholder="Nội dung"></textarea>
                        <div class="invalid-feedback"><?= vuilongnhapnoidung ?></div>
                    </div>
                    <input type="hidden" name="check_spam_tuvan">

                    <div class="tuvan-button">
                        <button type="submit"  name="submit-tuvan" value="Gửi thông tin"><span>Gửi thông tin</span></button>
                    </div>
                </form>
                <div class="img-thung"><img src="assets/images/img-thung.png" alt=""></div>
            </div>

        </div>
    </div>
</div>
<?php if (!empty($faq) || !empty($hoatdong)) { ?>
    <div class="wrap-tuvan">
        <div class="wrap-content">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="wrap-faq" id="cauhoithuonggap">
                        <div class="title-global title-global-left">
                            <h2 class="ttl2">Những Câu Hỏi Thường Gặp</h2>
                        </div>
                        <div class="box-faq">
                            <?php foreach($faq as $k=>$v){?>
                                <div class="js-faq">
                                    <p class="ttl js-faq-link"><span><?=$v['name'.$lang]?></span></p>
                                    <div class="desc js-faq-content">
                                        <?= $func->decodeHtmlChars($v['desc' . $lang]) ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="box-tuvan" id="cauhoithuonggap">
                        <div class="title-global title-global-left">
                            <h2 class="ttl2">HOẠT ĐỘNG</h2>
                        </div>
                        <div class="video-intro">
                            <?= $addons->set('video-select', 'video-select', 4); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>