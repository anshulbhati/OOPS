<?php
/**
|--------------------------------------------------------------------------
| PHP OOPS – TRAITS (Question 1)
|--------------------------------------------------------------------------
|
| QUESTION SUMMARY:
| Multiple classes need the same method.
| Inheritance is NOT allowed.
| Use a Trait to reuse code.
|
|--------------------------------------------------------------------------
| QUESTION:
|--------------------------------------------------------------------------
|
| 1. Create a trait named LoggerTrait
| 2. Add a method log($message)
| 3. Output format must be:
|    Log: <message>
| 4. Use this trait in two classes:
|    - UserServices
|    - OrderServices
| 5. Call log() from both classes
|
|--------------------------------------------------------------------------
| ANSWER (SOLUTION):
|--------------------------------------------------------------------------
*/

/* 
 | Step 1: Create Trait
 | A trait is used to share methods across multiple classes
 */
trait LoggerTrait {
    public function log($message) {
        echo "Log: " . $message . "<br>";
    }
}

/*
 | Step 2: Use Trait in UserServices class
 */
class UserServices {
    use LoggerTrait;
}

/*
 | Step 3: Use Trait in OrderServices class
 */
class OrderServices {
    use LoggerTrait;
}

/*
 | Step 4: Create objects and call log() method
 */
$user_log  = new UserServices();
$order_log = new OrderServices();

$user_log->log('UserService');
$order_log->log('OrderService');

/*
|--------------------------------------------------------------------------
| OUTPUT:
|--------------------------------------------------------------------------
| Log: UserService
| Log: OrderService
|--------------------------------------------------------------------------
|
| INTERVIEW POINT:
| Traits allow code reuse without inheritance and help avoid
| duplication when multiple classes need the same functionality.
|
*/


/**
|--------------------------------------------------------------------------
| PHP OOPS – TRAITS (Question 2)
|--------------------------------------------------------------------------
|
| QUESTION SUMMARY:
| Two traits have methods with the same name.
| Using both traits in one class causes a conflict.
| PHP provides keywords to resolve this conflict.
|
|--------------------------------------------------------------------------
| QUESTION:
|--------------------------------------------------------------------------
|
| 1. Create a trait FileLoggerTrait
|    - Method: log()
|    - Output: "Logging to file"
|
| 2. Create a trait DatabaseLoggerTrait
|    - Method: log()
|    - Output: "Logging to database"
|
| 3. Create a class LoggerService
|    - Use both traits
|    - Resolve method conflict so that:
|        a) FileLoggerTrait::log() is used by default
|        b) DatabaseLoggerTrait::log() is accessible
|           using a different method name
|
| 4. Call both methods from LoggerService object
|
|--------------------------------------------------------------------------
| CONDITIONS:
|--------------------------------------------------------------------------
|
| - Must use: insteadof
| - Must use: as
| - No inheritance
|
|--------------------------------------------------------------------------
| EXPECTED OUTPUT:
|--------------------------------------------------------------------------
|
| Logging to file
| Logging to database
|
|--------------------------------------------------------------------------
| WRITE YOUR ANSWER BELOW:
|--------------------------------------------------------------------------
*/

// 👉 Write your code here

trait FileLoggerTrait{
    public function log(){
        echo "Logging To File</br>";
    }
}

trait DatabaseLoggerTrait{
    public function log(){
        echo "Logging To Database</br>";
    }
}

class LoggerService{
    use FileLoggerTrait,DatabaseLoggerTrait{
        FileLoggerTrait::log insteadof DatabaseLoggerTrait;
            DatabaseLoggerTrait::log as databaseLog;
        
        
    }
}

$loggerService = new LoggerService();

$loggerService->databaseLog();
$loggerService->log();

/**
|--------------------------------------------------------------------------
| PHP OOPS – TRAITS (Question 3)
|--------------------------------------------------------------------------
|
| QUESTION SUMMARY:
| A trait can declare abstract methods.
| Any class using that trait MUST implement those methods.
| This makes traits behave like interfaces with shared logic.
|
|--------------------------------------------------------------------------
| QUESTION:
|--------------------------------------------------------------------------
|
| 1. Create a trait named NotificationTrait
|
| 2. Inside the trait:
|    - Create an abstract method send($message)
|    - Create a concrete method notify($message)
|      which internally calls send($message)
|
| 3. Create a class EmailNotification
|    - Use NotificationTrait
|    - Implement the send($message) method
|    - Output: "Email sent: <message>"
|
| 4. Create an object of EmailNotification
| 5. Call notify("Hello User")
|
|--------------------------------------------------------------------------
| CONDITIONS:
|--------------------------------------------------------------------------
|
| - Trait must contain an abstract method
| - Class MUST implement the abstract method
| - No interfaces allowed
|
|--------------------------------------------------------------------------
| EXPECTED OUTPUT:
|--------------------------------------------------------------------------
|
| Email sent: Hello User
|
|--------------------------------------------------------------------------
| WRITE YOUR ANSWER BELOW:
|--------------------------------------------------------------------------
*/

// 👉 Write your code here

trait NotificationTrait{
    abstract protected function send($message);
    public function notify($message){
        echo $this->send($message);
    }
}

class EmailNotification{
    use NotificationTrait;
    public function send($message){
        echo "Email sent: ".$message;
    }
}

$sendNotification = new EmailNotification();
$sendNotification->notify("Hello User");

