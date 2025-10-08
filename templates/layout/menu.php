<div class="menu">
  <ul class="menu-main">
    <li><a class="<?php if ($com == '' || $com == 'index') echo 'active'; ?> transition" href="" title="TRANG CHỦ">TRANG CHỦ</a></li>
    <li>
      <a class="<?php if ($com == 'gioi-thieu') echo 'active'; ?> transition" href="gioi-thieu" title="VỀ CHÚNG TÔI">VỀ CHÚNG TÔI</a>

    </li>
    <li>
      <a class="<?php if ($com == 'thung-carton') echo 'active'; ?> transition" href="thung-carton" title="Thùng Carton">Thùng Carton</a>
      <?php if (count($splistmenu1)) { ?>
        <ul>
          <?php foreach($splistmenu1 as $v) {?>
            <li>
              <a href="<?= $v[$sluglang] ?>"><?= $v['name' . $lang] ?></a>
            </li>
          <?php } ?>
        </ul>
      <?php } ?>
    </li>
    <li>
      <a class="<?php if ($com == 'in-thung-carton') echo 'active'; ?> transition" href="in-thung-carton" title="In Thùng Carton">In Thùng Carton</a>
      <?php if (count($splistmenu2)) { ?>
        <ul>
          <?php foreach($splistmenu2 as $v) {?>
            <li>
              <a href="<?= $v[$sluglang] ?>"><?= $v['name' . $lang] ?></a>
            </li>
          <?php } ?>
        </ul>
      <?php } ?>
    </li>
    <li><a class="<?php if ($com == 'bao-gia') echo 'active'; ?> transition" href="bao-gia" title="BÁO GIÁ">BÁO GIÁ</a></li>
    <li><a class="<?php if ($com == 'tin-tuc') echo 'active'; ?> transition" href="tin-tuc" title="TIN TỨC">TIN TỨC</a></li>
    <li><a class="<?php if ($com == 'lien-he') echo 'active'; ?> transition" href="lien-he" title="LIÊN HỆ">LIÊN HỆ</a></li>
  </ul>
</div>