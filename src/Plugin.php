<?php
declare(strict_types=1);
namespace AVClassAttendance;
use AVClass\Core\Router; use AVClass\Core\View; use AVClass\Core\Database;
final class Plugin {
 public function __construct(private Router $router,private View $view,private Database $db){}
 public function register():void{$this->view->environment()->getLoader()->addPath(dirname(__DIR__).'/templates','Attendance');$this->router->get('/plugins/attendance',function(){if(empty($_SESSION['user'])){header('Location: /login');return;}$rows=$this->db->pdo()->query('SELECT a.id,a.status,a.note,u.name AS student_name,cl.title AS class_title,a.attended_on FROM attendance_records a JOIN users u ON u.id=a.student_id JOIN classes cl ON cl.id=a.class_id ORDER BY a.attended_on DESC LIMIT 100')->fetchAll();$this->view->render('@Attendance/index.html.twig',['records'=>$rows,'user'=>$_SESSION['user']]);});}
}
