<?php
/**
 * HomeController (Halaman Landing/Home Page)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

class HomeController extends Controller {
    public function index(): void {
        $this->view('home/index', [
            'title' => 'Selamat Datang di Klinik Gigi Dinda Dental Smile Jambi'
        ]);
    }
}
