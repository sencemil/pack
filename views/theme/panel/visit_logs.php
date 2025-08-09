<div class="container mt-3">
    <div class="row mb-3">
    <h2>Kullanıcı Hareket Dökümü</h2>
    <div class="col-md-12" style="border:1px solid silver;padding:10px 10px;">
        <div class="btn btn-info btn-clear-logs" data-url="<?php echo URL.'visit_logs/clear_logs'?>"><img src="<?php echo PATH_THEME.'images/box_32px.png'?>"/> Kayıtları Temizle</div>
    </div>
    </div>

    <div class="row">
        <div class="table-list data-area">
            <table class="table table-sm table-hover fw-bold db-grid-table">
                <thead>
                    <th>Tarih</th>
                    <th>Tarayıcı</th>
                    <th>IP Adresi</th>
                    <th class="text-center">Sayfa URL'si</th>
                </thead>
                <tbody>
                    <?php foreach ($this->dbgrid as $val) {
                        $tarih=new DateTime($val['created_on']);
                        $html='<tr><td>'.$tarih->format('d.m.Y H:i:s').'</td>';
                        $html.='<td class="p">'.$val['user_agent'].'</td>';
                        $html.='<td>'.$val['user_ip_address'].'</td>';
                        $html.='<td class="text-center">'.$val['page_url'].'</td></tr>';
                        echo $html;
                    } ?>

                </tbody>
            </table>
        </div>
    </div>
</div>