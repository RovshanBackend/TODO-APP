<?php

namespace App\Controllers\Front;
use App\Core\BaseController;
use App\Models\Task;

class TaskController extends BaseController {

    private $taskModel;

    public function __construct(){

    $this->taskModel = new Task();

    }

    public function index() {

        
        $tasks = $this->taskModel->getAll();

        $this->render('front/tasks', ['tasks' => $tasks]);

    }

    public function create() {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';

            if (empty($title) || empty($description)) {
                return $this->render('front/create-task', ['error' => 'Bütün sahələri doldurun.']);
            }

            try {
                $this->taskModel->create($title, $description);
                return $this->render('front/create-task', ['success' => 'Tapşırıq uğurla yaradıldı.']);
            }catch (\Exception $e) {
                return $this->render('front/create-task', ['error' => 'Xəta baş verdi: ']);
            }
        } else {
            return $this->render('front/create-task');
        }
    }

    public function update($id) {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $title = htmlspecialchars(trim($_POST['title'] ?? ''));
        $description = htmlspecialchars(trim($_POST['description'] ?? ''));


        if (empty($title) || empty($description)) {
            return $this->render("front/update-task", [
                'error' => 'Bütün sahələri doldurun.',
                'id' => $id
            ]);
            
        }

        try {
            $this->taskModel->update($id,$title, $description);
            $task = $this->taskModel->getById($id);
            return $this->render("front/update-task", [
                'success' => 'Tapşırıq uğurla yeniləndi.',
                'task' => $task
            ]);

        } catch (\Exception $e) { 
            return $this->render("front/update-task", [
                'error' => 'Xəta baş verdi: ',
                'id' => $id
            ]);
        }
    }else {

        $task = $this->taskModel->getById($id);

        if (!$task) {
            return $this->render("front/update-task", ['error' => 'Tapşırıq tapılmadı.']);
        }
        return $this->render("front/update-task", [
            'task' => $task
        ]);
    }

    }

    public function delete($id){
        $task = $this->taskModel->getById($id);

        if($this->taskModel->delete($id)) {

        return $this->render('front/tasks',[
        'success' => 'Tapşırıq uğurla silindi.',
        'tasks' => $this->taskModel->getAll()
    ]);

    }else {
        return $this->render('front/tasks',[
            'error' => 'Tapşırıq silinmədi.',
        ]);

    }
    }
}