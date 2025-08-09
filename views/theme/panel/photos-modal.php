<!-- Personel Fotoğraf Yükle Modal -->
<div class="modal fade" id="loadPhotoPerson" tabindex="-1" role="dialog" aria-labelledby="loadPhotoPersonLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Fotoğraf Yükle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="text-align:center">
                <h5>Site Logonuzu buradan içe aktarabilirsiniz.</h5>
                    <div class="load-photo-pbar text-center" style="display:none" data-url="<?php echo URL.'admin/siteinfo/uploadPhoto'; ?>">
                        <img src="<?php echo PATH_THEME.'/images/giphy.gif'?>" width="128px" height="64px">
                    </div>
                    <input type="file" id="photoUpload" accept="image/jpeg,image/png"/>
                    <input type="button" id="uploadPersonPhoto" value="Yükle" />
                    <hr/>
                    <div id="dvPhoto-modal" class="dvPhoto-modal" style="font-size:smaller;">
            </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
            </div>
        </div>
    </div>
</div> <!-- Modal Div End -->