<style>
    .table {
    border-collapse: separate;
    border-spacing:0 5px;}
</style>
<div class="container mt-3">
    <div class="row mb-3">
    <h2>Kullanıcı Hareket Dökümü</h2>
    <div class="col-md-12" style="border:1px solid silver;padding:10px 10px;">
        <div class="btn btn-info btn-clear-logs" 
             data-url="<?php echo URL.'user_steps/clear_logs'?>">
            <img src="<?php echo PATH_THEME.'images/box_32px.png'?>"/> 
            Kayıtları Temizle
        </div>
    </div>
    </div>
    <div class="row">
        <div class="table-list data-area">
            <table class="table table-sm table-hover fw-bold db-grid-table">
                <thead>
                    <th>Tarih</th>
                    <th>Kullanıcı Adı</th>
                    <th>Level</th>
                    <th>İşlem</th>
                </thead>
                <tbody>
                    <?php foreach ($this->dbgrid as $val) {
                        $tarih=new DateTime($val['ad_date_time']);
                        $json=json_decode($val['json_process'],true);
                        /*echo '<pre>'; 
                        var_dump($json);
                        echo '</pre>';*/
                        $html='<tr><td>'.$tarih->format('d.m.Y H:i:s').'</td>';
                        $html.='<td class="p">'.$json['userName'].'</td>';
                        $html.='<td>'.$json['user_level'].'</td>';
                        $text='';
                        if  (isset($json['login_status'])) {
                            if ($json['login_status']=='loggedin'){
                                $text='Oturum açıldı.';
                            } else {
                                $text='Oturum kapatıldı.';
                            }
                        }
                        if (isset($json['userProcess'])) {
                            $text=$json['userProcess'];
                        }
                        $html.='<td class="text-start">'.$text.'</td></tr>';
                        echo $html;
                    } ?>

                </tbody>
            </table>
        </div>
    </div>
</div>