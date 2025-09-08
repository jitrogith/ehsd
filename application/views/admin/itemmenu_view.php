<div class="container mt-2 mb-4">
    <div class="d-flex justify-content-between gap-2 flex-wrap">
        <a href="<?= base_url('admin/itemtenaga') ?>" class="btn btn-primary flex-fill <?= $this->uri->segment(2) == 'itemtenaga' ? 'active shadow' : '' ?>">Tenaga</a>
        <a href="<?= base_url('admin/itemmaterial') ?>" class="btn btn-primary flex-fill <?= $this->uri->segment(2) == 'itemmaterial' ? 'active shadow' : '' ?>">Material</a>
        <a href="<?= base_url('admin/itemalat') ?>" class="btn btn-primary flex-fill <?= $this->uri->segment(2) == 'itemalat' ? 'active shadow' : '' ?>">Alat</a>
        <a href="<?= base_url('admin/itempekerjaan') ?>" class="btn btn-primary flex-fill <?= $this->uri->segment(2) == 'itempekerjaan' ? 'active shadow' : '' ?>">Item Pekerjaan</a>
        <a href="<?= base_url('admin/itemsmkk') ?>" class="btn btn-primary flex-fill <?= $this->uri->segment(2) == 'itemsmkk' ? 'active shadow' : '' ?>">SMKK</a>
        <a href="<?= base_url('admin/itempengujianteknis') ?>" class="btn btn-primary flex-fill <?= $this->uri->segment(2) == 'itempengujianteknis' ? 'active shadow' : '' ?>">Pengujian Teknis</a>
    </div>
</div>