<div class="wrap-news">
    <div class="wrap-content">
        <div class="title-global title-global--center">
            <h2 class="ttl2"><?= (!empty($titleCate)) ? $titleCate : @$titleMain ?></h2>
        </div>
    </div>
    <div class="wrap-content">
        <?php $baogia = $cache->get("select content$lang from #_static where type = ? limit 0,1", array('bao-gia'), 'fetch', 7200);?>
        <?php if (!empty($baogia)) {?>
            <div class="content-main w-clear"><?= $func->decodeHtmlChars($baogia['content' . $lang]) ?></div>
        <?php } ?>
</div>
<div class="wrap-dktuvan mb-100">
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

<div class="wrap-content">
        <div class="content-main row">
            <?php if (!empty($news)) {
                foreach ($news as $k => $v) { ?>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 item-news-mb">
                        <a class="item-news" href="<?= $v[$sluglang] ?>" title="<?= $v['name' . $lang] ?>">
                            <div class="img-thumb">
                                <span class="scale-img">
                                    <?= $func->getImage(['class' => 'w-100', 'sizes' => '405x269x1', 'upload' => UPLOAD_NEWS_L, 'image' => $v['photo'], 'alt' => $v['name' . $lang]]) ?>
                                </span>
                            </div>
                            <div class="news-info">
                                <div class="cate"><?=$titleMain?> <span class="date"><?= date("d/m/Y", $v['date_created']) ?></span></div>
                                <h3 class="news-name">
                                    <?= $v['name' . $lang] ?>
                                </h3>
                                <div class="desc"><?= $v['desc' . $lang] ?></div>
                                <div class="timhieu"><span>Tìm hiểu thêm</span></div>
                            </div>
                        </a>
                    </div>
                <?php }
            } else { ?>
                <div class="col-12">
                    <div class="alert alert-warning w-100" role="alert">
                        <strong><?= khongtimthayketqua ?></strong>
                    </div>
                </div>
            <?php } ?>
            <div class="clear"></div>
            <div class="col-12">
                <div class="pagination-home w-100"><?= (!empty($paging)) ? $paging : '' ?></div>
            </div>
        </div>
    </div>
</div>
