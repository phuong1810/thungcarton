<div class="footer">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-12 col-sm-12 col-md-6 cont-foot1">
                <div class="title-footer">THƯƠNG HIỆU THÀNH VIÊN</div>
                <div class="thuonghieutv">
                    <?php foreach($thuonghieu as $v) { ?>
                        <div>
                            <a href="<?=$v['link']?>" target="_blank" title="<?=$v['ten'.$lang]?>">
                                <div class="img">
                                    <img onerror="this.src='<?=THUMBS?>/92x92x1/assets/images/noimage.png';" src="<?=THUMBS?>/92x92x1/<?=UPLOAD_PHOTO_L.$v['photo']?>" alt="<?=$v['ten'.$lang]?>" title="<?=$v['ten'.$lang]?>"/>
                                </div>
                            </a>
                        </div>
                    <?php } ?>
                </div>
                <div class="cont-footer">
                    <?= $func->decodeHtmlChars($footer['content' . $lang]) ?>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-6 cont-foot2">
                <div class="title-footer">THÔNG TIN LIÊN HỆ</div>
                <div class="info-footer">
                    <div class="info-footer-li">Địa chỉ: <?=$optsetting['address']?></div>
                    <div class="info-footer-li">Hotline: <?=$optsetting['hotline']?></div>
                    <div class="info-footer-li">Email: <?=$optsetting['email']?></div>
                    <div class="info-footer-li">MST: <?=$optsetting['mst']?></div>
                    <div class="info-footer-li">Website: <?=$optsetting['website']?></div>

                </div>
                <div class="note">
                    <p>
                    Chúng tôi không thực hiện bất kì yêu cầu nâng giá, kê giá từ phía khách hàng và nhân viên.
                    </p>
                    <p>
                    We will not do any requests to raise prices, adjust prices from both the customer and the staff
                    </p>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-6 cont-foot3">
                <div class="title-footer">HƯỚNG DẪN VÀ THÔNG TIN</div>
                <ul class="mb24">
                    <?php foreach($huongdan as $k=>$v){if($k<6){?>
                        <li><a href="<?=$v[$sluglang]?>" title="<?=$v['name'.$lang]?>"><span>- <?=$v['name'.$lang]?></span></a></li>
                    <?php } } ?>
                </ul>
                <div class="title-footer">CHÍNH SÁCH</div>
                <ul class="mb24">
                    <?php foreach($chinhsach as $k=>$v){if($k<6){?>
                        <li><a href="<?=$v[$sluglang]?>" title="<?=$v['name'.$lang]?>"><span>- <?=$v['name'.$lang]?></span></a></li>
                    <?php } } ?>
                </ul>
            </div>
            <div class="col-12 col-sm-12 col-md-6 cont-foot4">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="title-footer">PHƯƠNG THỨC THANH TOÁN</div>
                        <img class="mb24" src="assets/images/phuongthuc.png" alt="Thanh toán được chấp nhận">
                    </div>
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="title-footer">TÌM ĐỒNG ĐỘI</div>
                        <img src="assets/images/timdongdoi.png" alt="Thanh toán được chấp nhận">
                    </div>
                </div>


            </div>
        </div>
        <div class="copyright">
            <?=$optsetting['copyright']?>
        </div>
    </div>
</div>