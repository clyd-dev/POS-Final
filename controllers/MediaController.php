<?php
require_once BASE_PATH . '/core/Controller.php';

/**
 * Serves public media stored in the database.
 */
class MediaController extends Controller {

    public function menu($id) {
        $menuModel = $this->model('Menu');
        $image = $menuModel->getImage((int) $id);

        if (!$image) {
            http_response_code(404);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'Image not found';
            return;
        }

        header('Content-Type: ' . $image['mime']);
        header('Content-Length: ' . strlen($image['data']));
        header('Cache-Control: public, max-age=604800, immutable');
        header('X-Content-Type-Options: nosniff');

        echo $image['data'];
    }
}
