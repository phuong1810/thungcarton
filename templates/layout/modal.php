<?php if (!empty($popup)) { ?>
    <!-- Modal popup -->
    <div class="modal fade" id="popup" tabindex="-1" role="dialog" aria-labelledby="popupModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="popupModalLabel"><?= $popup['name' . $lang] ?></h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <a href="<?= $popup['link'] ?>">
                        <?= $func->getImage(['sizes' => '800x530x1', 'upload' => UPLOAD_PHOTO_L, 'image' => $popup['photo'], 'alt' => 'Popup']) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<!-- Modal cart -->
<div class="modal fade" id="popup-cart" tabindex="-1" role="dialog" aria-labelledby="popup-cart-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="popup-cart-label"><?= giohangcuaban ?></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>

<?php /*
<!-- Modal prototype -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target=".exampleModal">
	Open Modal
</button>
<div class="modal fade exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title" id="exampleModalLabel">Modal title</h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				...
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="button" class="btn btn-primary">Save changes</button>
			</div>
		</div>
	</div>
</div>
*/ ?>


<!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".modalbaogia">
	Open Modal
</button> -->
<div class="modal fade modalbaogia" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title modal-title2" id="exampleModalLabel">Đăng ký tư vấn báo giá</h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
                <div class="desc-dktuvan mb-3">Nhập thông tin vào form để chúng tôi liên hệ báo giá sớm nhất ngay hôm nay</div>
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
			</div>
		</div>
	</div>
</div>