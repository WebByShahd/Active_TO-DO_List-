<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>To-Do List</title>
  <link href="wallpaperflare.com_wallpaper (1).jpg" type="image/x-icon" rel="icon">
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f0f4f8;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      color: #333;
      padding-bottom: 20px;
    }

    header {
      background-color: #4a90e2;
      width: 100%;
      padding: 10px;
      text-align: center;
      color: white;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    header h1 {
      margin: 0;
      font-size: 2.5em;
    }

    fieldset {
      background-color: white;
      border: 1px solid #d1d9e6;
      border-radius: 10px;
      padding: 25px 30px;
      width: 100%;
      max-width: 900px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      margin: 5px auto;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    legend {
      font-size: 1.5em;
      color: #4a90e2;
      font-weight: bold;
    }

    p, h2, h3, h4 {
      color: #333;
      margin: 3px 0;
      font-size: 1.1em;
      font-weight: bold;
    }

    input[type="checkbox"] {
      margin-right: 10px;
      accent-color: #4a90e2;
    }

    label {
      font-size: 1.1em;
      color: #555;
    }

    input[type="text"], select {
      width: 100%;
      margin: 2px 0;
      border: 3px solid #d1d9e6;
      border-radius: 15px;
      font-size: 1.1em;
      background-color: #edeff2;
      padding: 4px;
    }

    textarea {
      width: 100%;
      margin: 3px 0;
      border: 3px solid #d1d9e6;
      border-radius: 15px;
      font-size: 1.1em;
      background-color: #edeff2;
      padding: 8px;
      resize: vertical;
    }

    input[type="text"]:focus,
    textarea:focus,
    select:focus {
      outline: none;
      border-color: #4a90e2;
      box-shadow: 0 0 5px rgba(74, 144, 226, 0.3);
    }

    button {
      background-color: #4a90e2;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      font-size: 1em;
      cursor: pointer;
      transition: background-color 0.3s;
      margin: 3px;
    }

    button:hover {
      background-color: #00aaffff;
    }

    .button-group {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    .task-item {
      background: #e6f0ff;
      padding: 10px;
      margin-bottom: 8px;
      border-radius: 8px;
      border: 1px solid #4489e9ff;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .completed {
      text-decoration: line-through;
      opacity: 0.6;
    }

    #tasksContainer {
      max-height: 180px;
      overflow-y: auto;
      margin: 60 auto;
      padding: 15px;
      margin-bottom: 7px;
    }

    footer {
      background-color: #4a90e2;
      width: 100%;
      padding: 8px;
      text-align: center;
      color: white;
      position: fixed;
      bottom: 0;
    }

    .form-row {
      display: flex;
      gap: 20px;
      align-items: flex-start;
    }

    .form-row > div {
      flex: 1;
    }

    @media (max-width: 600px) {
      fieldset {
        width: 90%;
        padding: 20px 25px;
      }

      header h1 {
        font-size: 2em;
      }

      .form-row {
        flex-direction: column;
        gap: 8px;
      }

      #tasksContainer {
        padding: 12px;
        max-height: 150px;
      }

      .button-group {
        margin-top: 10px;
      }
    }
  </style>
</head>

<body>
  <header>
    <h1>To-Do List</h1>
  </header>

 <form id="todoForm" method="POST" action="">
    <fieldset>
      <legend><b>You Are The Best</b></legend>
      <p><b>Your Tasks</b></p>

      <div id="tasksContainer">
        <div class="task-item">
          <div>
            <input type="checkbox" id="gym" name="todo[]" value="Gym">
            <label for="gym">Going to gym</label>
          </div>
          <button type="button" class="task-action">Delete</button>
        </div>
        <div class="task-item">
          <div>
            <input type="checkbox" id="eat" name="todo[]" value="Eating">
            <label for="eat">Eat healthy</label>
          </div>
          <button type="button" class="task-action">Delete</button>
        </div>
        <div class="task-item">
          <div>
            <input type="checkbox" id="read" name="todo[]" value="Read">
            <label for="read">Reading</label>
          </div>
          <button type="button" class="task-action">Delete</button>
        </div>
        <div class="task-item">
          <div>
            <input type="checkbox" id="write" name="todo[]" value="Write">
            <label for="write">Writing</label>
          </div>
          <button type="button" class="task-action">Delete</button>
        </div>
      </div>

      <div class="form-row">
        <div>
          <h2>Add Task</h2>
          <input required name="task_name" id="taskName" type="text" placeholder="Write your task">
        </div>
        <div>
          <h4>Level</h4>
          <select id="level" name="level">
            <optgroup label="Level of Task">
              <option value="hard">Hard</option>
              <option value="medium">Medium</option>
              <option selected value="easy">Easy</option>
            </optgroup>
          </select>
        </div>
      </div>

      <div>
        <h3>Type of Task:</h3>
        <input list="task_types" name="task_type" id="taskType">
        <datalist id="task_types">
          <option value="Track">
          <option value="Skills">
          <option value="Home">
        </datalist>
      </div>

      <textarea name="task_description" id="taskDescription" required cols="40" rows="7" maxlength="500" minlength="5" placeholder="Description of task"></textarea>

      <div class="button-group">
        <button type="submit" name="submitbtn" id="submitbtn">Submit</button>
        <button type="reset" id="submitbtn">Clear</button>
      </div>
    </fieldset>
  </form>

  <footer>
    <p>&copy; 2025 To-Do List App</p>
  </footer>

  <script>
    const form = document.getElementById("todoForm");
    const tasksContainer = document.getElementById("tasksContainer");

    // ✅ حذفنا الدالة دي اللي كانت بتضيف التاسك داخل HTML فقط
    // form.addEventListener("submit", function (e) { ... });

    // ✅ نخلي الأكواد دي بس لتعامل مع التاسكات القديمة (لو موجودة)
    document.querySelectorAll(".task-item").forEach((taskItem) => {
      const checkbox = taskItem.querySelector("input[type='checkbox']");
      const actionButton = taskItem.querySelector(".task-action");

      checkbox.addEventListener("change", () => {
        taskItem.classList.toggle("completed");
        actionButton.textContent = checkbox.checked ? "Refresh" : "Delete";
      });

      actionButton.addEventListener("click", () => {
        if (checkbox.checked) {
          checkbox.checked = false;
          taskItem.classList.remove("completed");
          actionButton.textContent = "Delete";
        } else {
          taskItem.remove();
        }
      });
    });
</script>

 <?php
if (isset($_POST["submitbtn"])) {
    // Database connection
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "listdb";

    $conn = mysqli_connect($host, $user, $pass, $db);

    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Get form data safely
    $task_name = mysqli_real_escape_string($conn, $_POST["task_name"]);
    $task_type = mysqli_real_escape_string($conn, $_POST["task_type"]);
    $level = mysqli_real_escape_string($conn, $_POST["level"]);
    $description = mysqli_real_escape_string($conn, $_POST["task_description"]);

    // Check if task name is empty
    if (empty($task_name)) {
        echo "<script>alert('Task name cannot be empty!');</script>";
        exit;
    }

    // Insert into database
    $insert = "INSERT INTO tasks (task_name, task_type, level, description) 
               VALUES ('$task_name', '$task_type', '$level', '$description')";
    
    $result = mysqli_query($conn, $insert);

    if ($result) {
        echo "<script>alert('✅ Task added successfully!');</script>";
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>

</body>
</html>
