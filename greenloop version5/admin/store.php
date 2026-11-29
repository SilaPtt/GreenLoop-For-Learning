<?php 
require '../init.php';
require '../controller/admin_marketplace.php';
    head('จัดการข้อมูลร้านค้า');
?>
<div class="card card-body">
    <table class="table table-stripped bg-white text-middle" id="store_table">
        <thead>
            <tr>
                <th>เลขที่</th>
                <th>สมาชิก</th>
                <th>สินค้า</th>
                <th>ที่อยู่จัดส่ง</th>
                <th>ยอด</th>
                <th>สลิป</th>
                <th>อนุมัติ</th>
            </tr>
        </thead>
        <tbody>
                <?php foreach($order as $o): ?>
                    <tr>
                        <td><?= e($o['order_number'])?></td>
                        <td><?= e($o['name'])?></td>
                        <td><?= e($o['item'])?></td>
                        <td><?= nl2br($o['shipping_address'])?></td>
                        <td><?= number_format((float) $o['total'],2)?>
                            <?php if((int) $o['points_used'] > 0): ?>
                                <small class="d-block text-muted"><?= (int) $o['points_used']?> แต้มลด ฿:<?= number_format((float) $o['discount'], 2)?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($o['payment_slip_path'] !== ''): ?>
                                <a href="<?= $o['payment_slip_path']?>">
                                    <img src="<?= e($o['payment_slip_path'])?>" alt="รูปสินค้า" style="max-width: 90px; max-height: 70px; object-fit: cover;">
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <form action="" method="post">
                                <input type="hidden" name="order_id" value="<?= (int) $o['id']?>">
                                <button class="btn btn-outline-success" type="submit" name="order_action" value="approve">อนุมัติ</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function(){
        const table = $('#store_table').DataTable({
            language: {
                emptyTable: "ไม่มีข้อมูลในตาราง"
            }
        });
    });
</script>
<?php
    foot()
?>