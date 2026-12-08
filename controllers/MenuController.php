<?php
require_once BASE_PATH . '/core/Controller.php';

class MenuController extends Controller {

    /**
     * Read and validate an uploaded image.
     * Images are stored in the database so they survive on read-only
     * serverless filesystems (Vercel).
     *
     * @return array{mime:string,data:string}|null
     */
    private function readUploadedImage(&$error = null) {
        $error = null;

        if (!isset($_FILES['image'])) {
            return null;
        }

        $file = $_FILES['image'];

        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = 'Image upload failed (error code ' . (int) $file['error'] . ').';
            return null;
        }

        // TiDB limits a single row to 6 MiB by default; 4 MB leaves headroom.
        $maxSize = 4 * 1024 * 1024;

        if ($file['size'] > $maxSize) {
            $error = 'Image is too large. Maximum size is 4MB.';
            return null;
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            $error = 'Invalid image upload.';
            return null;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = ['image/jpeg', 'image/png', 'image/gif'];

        if (!in_array($mime, $allowed, true)) {
            $error = 'Invalid image file. Allowed formats: JPG, PNG, JPEG, GIF.';
            return null;
        }

        $data = file_get_contents($file['tmp_name']);

        if ($data === false || $data === '') {
            $error = 'Could not read the uploaded image.';
            return null;
        }

        return ['mime' => $mime, 'data' => $data];
    }
    
    public function index() {
        $this->requireAuth();
        
        $menuModel = $this->model('Menu');
        
        $category = isset($_GET['category']) ? $this->sanitize($_GET['category']) : null;
        $search = isset($_GET['search']) ? $this->sanitize($_GET['search']) : null;
        
        $data = [
            'page_title' => 'Menu Management',
            'menu_items' => $menuModel->getAll($category, $search),
            'categories' => $menuModel->getCategories(),
            'current_category' => $category,
            'current_search' => $search
        ];
        
        $this->view('menu/index', $data);
    }
    
    public function create() {
        $this->requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $this->sanitize($_POST['name'] ?? ''),
                'category' => $this->sanitize($_POST['category'] ?? ''),
                'description' => $this->sanitize($_POST['description'] ?? ''),
                'price' => (float) ($_POST['price'] ?? 0),
                'stock' => (int) ($_POST['stock'] ?? 0)
            ];
            
            $errors = $this->validateRequired([
                'name' => $data['name'],
                'category' => $data['category'],
                'price' => $data['price']
            ]);
            
            $image = $this->readUploadedImage($imageError);

            if ($imageError) {
                $errors[] = $imageError;
            }
            
            if (empty($errors)) {
                $menuModel = $this->model('Menu');
                $newId = $menuModel->create($data);

                if ($newId) {
                    if ($image && !$menuModel->saveImage($newId, $image['mime'], $image['data'])) {
                        $_SESSION['error'] = 'Menu item added, but the image could not be saved.';
                        $this->redirect('/menu');
                    }

                    $_SESSION['success'] = 'Menu item added successfully';
                    $this->redirect('/menu');
                } else {
                    $_SESSION['error'] = 'Failed to add menu item';
                }
            } else {
                $_SESSION['errors'] = $errors;
            }
        }
        
        $data = ['page_title' => 'Add Menu Item'];
        $this->view('menu/create', $data);
    }
    
    public function edit($id) {
        $this->requireAuth();
        
        $menuModel = $this->model('Menu');
        $item = $menuModel->getById($id);
        
        if (!$item) {
            $_SESSION['error'] = 'Menu item not found';
            $this->redirect('/menu');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $this->sanitize($_POST['name'] ?? ''),
                'category' => $this->sanitize($_POST['category'] ?? ''),
                'description' => $this->sanitize($_POST['description'] ?? ''),
                'price' => (float) ($_POST['price'] ?? 0),
                'stock' => (int) ($_POST['stock'] ?? 0),
                'status' => $this->sanitize($_POST['status'] ?? 'Available'),
                'image' => $item['image'] // keep legacy image value
            ];
            
            $image = $this->readUploadedImage($imageError);

            if ($imageError) {
                $_SESSION['error'] = $imageError;
                $this->redirect('/menu/edit/' . $id);
            }
            
            if ($menuModel->update($id, $data)) {
                if ($image && !$menuModel->saveImage($id, $image['mime'], $image['data'])) {
                    $_SESSION['error'] = 'Menu item updated, but the image could not be saved.';
                    $this->redirect('/menu');
                }

                $_SESSION['success'] = 'Menu item updated successfully';
                $this->redirect('/menu');
            } else {
                $_SESSION['error'] = 'Failed to update menu item';
            }
        }
        
        $data = [
            'page_title' => 'Edit Menu Item',
            'item' => $item
        ];
        
        $this->view('menu/edit', $data);
    }
    
    public function delete($id) {
        $this->requireAuth();
        
        $menuModel = $this->model('Menu');
        
        if ($menuModel->delete($id)) {
            $_SESSION['success'] = 'Menu item deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete menu item. It may be referenced in orders.';
        }
        
        $this->redirect('/menu');
    }
}
