<?= $this->extend('Staff/layouts/default') ?>

<?= $this->section('title') ?>
Edit Permintaan Barang - Staff Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Permintaan Barang</h1>

    <form action="<?= base_url('/staff/permintaan/update/'.$request['id']) ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label for="request_date">Tanggal Permintaan</label>
            <input type="text" class="form-control" id="request_date" name="request_date" value="<?= $request['request_date'] ?>" readonly>
        </div>

        <div class="form-group">
            <label for="items">Barang yang Diminta</label>
            <select class="form-control" id="items" name="items[]" multiple required>
                <?php foreach ($items as $item): ?>
                    <option value="<?= $item['id'] ?>" 
                        <?= in_array($item['id'], array_column($request['items'], 'item_id')) ? 'selected' : '' ?>>
                        <?= $item['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="quantities">Jumlah Barang</label>
            <input type="number" class="form-control" id="quantities" name="quantities[]" required>
        </div>

        <button type="submit" class="btn btn-primary">Perbarui Permintaan</button>
    </form>

</div>
<?= $this->endSection() ?>
