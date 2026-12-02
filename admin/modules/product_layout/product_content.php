<?php
	$product_count = (new database(true))->db_getonerow("SELECT COUNT(*) AS n FROM ms_shoes ms INNER JOIN ms_brand mb ON mb.brand_id = ms.brand_id");
	$brand_obj = new brand(true);
?>
<div class="admin-head">
  <div>
    <h1>Products <span class="count" id="product_count"><?php echo (int)($product_count["n"] ?? 0); ?> total</span></h1>
    <p>Everything on sale in the store. Edit a product to change its details or upload a new main photo.</p>
  </div>
  <button type="button" class="btn btn--primary add_data"><?php echo icon('plus'); ?> Add product</button>
</div>

<section class="card panel" id="dataformplaceholder" aria-labelledby="product_form_title" hidden>
  <div class="panel__head">
    <h2 id="product_form_title">Add product</h2>
    <button type="button" class="btn btn--ghost btn--icon" id="closeform"><?php echo icon('close'); ?><span class="sr-only">Close form</span></button>
  </div>
  <p class="alert alert--error" id="updatestatus" role="alert" hidden></p>
  <form id="thedataform" name="thedataform" class="form-grid" method="post" enctype="multipart/form-data" novalidate>
    <input type="hidden" id="shoes_id" name="shoes_id" value="">
    <div class="field span-2">
      <label for="shoes_name">Product name <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="text" id="shoes_name" name="shoes_name" maxlength="255" required>
    </div>
    <div class="field">
      <label for="brand_id">Brand <span class="req" aria-hidden="true">*</span></label>
      <select class="select" name="brand_id" id="brand_id" required>
        <option value="">Select a brand</option>
        <?php echo $brand_obj->createoptionbrand(0); ?>
      </select>
    </div>
    <div class="field">
      <label for="price">Price (Rp) <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="number" min="0" step="1000" inputmode="numeric" name="price" id="price" required>
    </div>
    <div class="field">
      <label for="stock">Stock <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="number" min="0" step="1" inputmode="numeric" name="stock" id="stock" required>
    </div>
    <div class="field span-2">
      <label for="desc">Description <span class="req" aria-hidden="true">*</span></label>
      <textarea class="textarea" id="desc" name="desc" rows="4" required></textarea>
    </div>
    <div class="field span-2" id="field_upload">
      <label for="shoes_image">Main photo</label>
      <div class="upload-row">
        <input type="file" id="shoes_image" name="shoes_image" accept="image/jpeg,image/png,image/gif,image/webp" aria-describedby="upload_hint">
        <button type="button" class="btn btn--sm" id="uploadimage"><?php echo icon('upload'); ?> Upload photo</button>
      </div>
      <span class="hint" id="upload_hint">JPG, PNG, GIF or WEBP, max 2 MB. The upload becomes the main product photo right away.</span>
      <div class="current-image" id="currentimage"></div>
    </div>
    <div class="span-2 form-actions" style="margin-top:0">
      <button type="button" class="btn btn--primary" id="addshoes" name="addshoes">Add product</button>
      <button type="button" class="btn btn--primary" id="editshoes" name="editshoes">Save changes</button>
      <button type="button" class="btn btn--ghost" id="cancelform">Cancel</button>
    </div>
  </form>
</section>

<div class="table-card">
  <table class="table table--stack" id="datalisttable">
    <caption class="sr-only">Products</caption>
    <thead>
      <tr>
        <th scope="col">Product</th>
        <th scope="col">Brand</th>
        <th scope="col" class="num">Stock</th>
        <th scope="col" class="num">Price</th>
        <th scope="col"><span class="sr-only">Actions</span></th>
      </tr>
    </thead>
    <tbody>
      <tr><td colspan="5" class="muted-cell">Loading products&hellip;</td></tr>
    </tbody>
  </table>
</div>
