<style>
.table-left .btn {
    min-width: 120px;
}
.table-right {
    float:left !important;
}
.table-right .btn {
    min-width: 160px;
}

.table-list {
    height: 960px !important;
    max-height: 960px !important;
    overflow: auto;  
}

.selected {
    background-color: #0d6efd;
    color : white;
}

a { text-decoration: none;}

</style> 

<div class="container mt-3">
    <div class="row">
        <h3>Parametre Tanımlamaları</h2>
        <p>Üretim aşamasında parça bazlı yapılacak işlemleri düzenleyip yenilerini ekleyebilirsiniz.</p>
        <div class="col-md-12" style="border:1px solid silver;padding:10px 10px;">
            <div class="btn btn-warning btn-new-eleman"><img src="<?php echo PATH_THEME.'images/settings_48px.png'?>"/> Yeni </div>
        </div>
    </div>
    <form id="param-data" method="POST" class="needs-validation" action="" autocomplete="off" novalidate>   
    <div class="row">
       <div class="col-md-6" style="border:1px solid silver;padding: 12px 3px;">
            <?php if (isset($this->params) && sizeof($this->params)>0) {
                foreach($this->params as $val) {
                    $param_uuid=$val['param_uuid'];
                    $param_name=$val['param_name'];
                    $process=json_decode($val['param_values'],true);
                }
            } else {
                $param_uuid=0;
                $param_name='';
                $process='';
            } ?>
            <table class="table table-sm table-left">
                <tbody>
                <tr>
                    <td><div class="btn btn-success btn-sm">Parametre Adı</div></td>
                    <td>
                        <input type="text" name="param_name" class="form-control form-control-sm text-uppercase param_name" value="<?php echo $param_name;?>">
                        <input type="hidden" name="param_uuid" class="param_uuid" value="<?php echo $param_uuid?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        <label>Yeni İşlem</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control form-control-sm text-uppercase new-param" name="new-param" placeholder="İşlem Ekleyin">
                            <button class="btn btn-outline-secondary btn-add-process" type="button" id="button-addon2">Ekle</button>
                        </div>
                        <p class="text-start" style="font-size:smaller">Eklenen işlemi çıkartmak için üzerine çift tıklayınız.</p>
                    </td>
                    <td>
                        <select name="param-values" class="form-select process_list" multiple>
                            <?php 
                            if ($process!='') {
                                foreach($process as $val) {
                                    echo '<option value="'.$val.'">'.$val.'</option>';        
                                }
                            }?>
                        </select>    
                        </td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center">
                    <div class="btn btn-danger btn-save-param" data="<?php echo URL.'parameters/save_param_data'?>"><img src="<?php echo PATH_THEME.'images/save_.png'?>"/> Kaydet</div>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        </form>
        
        <div class="col-md-6" style="border:1px solid silver;padding: 12px 3px;">
            <table class="table table-sm table-right">
                <tr>
                    <td>
                        <div class="table-list data-area" data-url="<?php echo URL.'parameters/find_params/';?>" path="<?php echo URL.'parameters/remove_this_param'?>" theme-data="<?php echo PATH_THEME;?>">
                            <table class="table table-sm table-hover db-grid-table">
                                <thead>
                                    <th>No</th>
                                    <th>Parametre Adı</th>
                                    <th>İşlemler</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    <?php $html='';
                                        foreach ($this->dbgrid as $val) {
                                            $html.='<tr><td class="p">'.$val['param_uuid'].'</td>';
                                            $html.='<td>'.$val['param_name'].'</td><td>'.$val['param_values'].'</td>';
                                            $html.='<td><img src="'.PATH_THEME.'images/close_window_48px.png" class="remover remove-part" data="'.$val['param_uuid'].'"/></td></tr>';
                                        } 
                                        echo $html;                                    
                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>        
        </div>
        
    </div>
</div>
<div class="clearfix mt-4"></div>

<?php require("modal-page.php"); ?>