<div class="container">
    <form method="post">
        <div class="mb-3">
            <label for="category_name" class="form-label">Kategoriya nomi</label>
            <input type="text" class="form-control" id="category_name" name="name" value="<?= $category->name ?>">
        </div>
        <button type="submit" name="sub_update" class="btn btn-primary">Submit</button>
    </form>
</div>