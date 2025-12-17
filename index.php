<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      Андрианова Мария Ивановна - Группа 241-361 - Лабораторная работа №9.
      Вариант 1
    </title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <header>
      <div class="header-content">
        <img
          src="Логотип.webp"
          alt="Логотип Московского Политеха"
          class="university-logo"
        />
        <div class="header-info">
          <h1>Лабораторная работа №9. Вариант 1</h1>
          <div class="student-details">
            <p><strong>ФИО:</strong> Андрианова Мария Ивановна</p>
            <p><strong>Группа:</strong> 241-361</p>
          </div>
        </div>
      </div>
    </header>

    <main>
      <div class="content-wrapper">
        <?php
        $start_value = -10;
        $encounting = 50;
        $step = 0.5;
        $min_limit = -200;
        $max_limit = 1000;
        $type = 'A';
        
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['start_value'])) {
            $start_value = floatval($_GET['start_value']);
            $encounting = intval($_GET['encounting']);
            $step = floatval($_GET['step']);
            $min_limit = floatval($_GET['min_limit']);
            $max_limit = floatval($_GET['max_limit']);
            $type = $_GET['type'];
        }
        
        echo '<div class="params-form">';
        echo '<h3>Настройка параметров вычислений</h3>';
        echo '<form method="GET" action="">';
            
        echo '<div class="form-row">';
        echo '<span class="form-label">Начальное значение x:</span>';
        echo '<div class="form-field">';
        echo '<input type="number" step="any" name="start_value" value="' . $start_value . '" required>';
        echo '</div>';
        echo '</div>';
        
        echo '<div class="form-row">';
        echo '<span class="form-label">Количество значений:</span>';
        echo '<div class="form-field">';
        echo '<input type="number" name="encounting" value="' . $encounting . '" min="1" required>';
        echo '</div>';
        echo '</div>';
        
        echo '<div class="form-row">';
        echo '<span class="form-label">Шаг изменения x:</span>';
        echo '<div class="form-field">';
        echo '<input type="number" step="any" name="step" value="' . $step . '" required>';
        echo '</div>';
        echo '</div>';
        
        echo '<div class="form-row">';
        echo '<span class="form-label">Минимальное значение функции:</span>';
        echo '<div class="form-field">';
        echo '<input type="number" step="any" name="min_limit" value="' . $min_limit . '" required>';
        echo '</div>';
        echo '</div>';
        
        echo '<div class="form-row">';
        echo '<span class="form-label">Максимальное значение функции:</span>';
        echo '<div class="form-field">';
        echo '<input type="number" step="any" name="max_limit" value="' . $max_limit . '" required>';
        echo '</div>';
        echo '</div>';
        
        echo '<div class="form-row">';
        echo '<span class="form-label">Тип верстки:</span>';
        echo '<div class="form-field">';
        echo '<select name="type" required>';
        $types = array('A', 'B', 'C', 'D', 'E');
        foreach ($types as $t) {
            $selected = ($t == $type) ? 'selected' : '';
            echo '<option value="' . $t . '" ' . $selected . '>' . $t . '</option>';
        }
        echo '</select>';
        echo '</div>';
        echo '</div>';
        
        echo '<button type="submit" class="submit-btn">Вычислить</button>';
        echo '</form>';
        echo '</div>';
        
        $sum = 0;
        $count = 0;
        $min_value = INF;
        $max_value = -INF;
        $results = array();
        
        // ВАРИАНТ 1: ЦИКЛ FOR (ВЫБРАННЫЙ)
        $x = $start_value;
        for ($i = 0; $i < $encounting; $i++, $x += $step) {
          if ($x <= 10) {
            $f = 10 * $x - 5;
          } elseif ($x < 20) {
            $f = ($x + 3) * pow($x, 2);
          } else {
            if ($x == 25) {
              $f = 'error';
            } else {
              $f = 3 / ($x - 25);
            }
          }
          
          if ($f !== 'error') {
            $f = round($f, 3);
            
            if ($f >= $max_limit || $f < $min_limit) {
              break;
            }
            
            $sum += $f;
            $count++;
            if ($f < $min_value) {
              $min_value = $f;
            }
            if ($f > $max_value) {
              $max_value = $f;
            }
          }
          
          $results[] = array('x' => $x, 'f' => $f);
        }
        
        echo "<h2>Результаты вычислений функции</h2>";
        echo "<div class='function-info'>";
        echo "<p><strong>Функция:</strong> f(x) = ";
        echo "<span class='piecewise'>";
        echo "10x - 5, при x ≤ 10<br>";
        echo "(x + 3)·x², при 10 < x < 20<br>";
        echo "3/(x - 25), при x ≥ 20";
        echo "</span></p>";
        echo "<p><strong>Параметры:</strong> начальное x = $start_value, шаг = $step, количество = $encounting</p>";
        echo "<p><strong>Пределы функции:</strong> от $min_limit до $max_limit</p>";
        echo "</div>";
        
        echo "<div class='results-container'>";
        
        if (count($results) > 0) {
          switch ($type) {
            case 'A':
              // Простая верстка текстом
              foreach ($results as $result) {
                echo "f(" . $result['x'] . ") = " . $result['f'] . "<br>";
              }
              break;
              
            case 'B':
              // Маркированный список
              echo "<ul class='results-list'>";
              foreach ($results as $result) {
                echo "<li>f(" . $result['x'] . ") = " . $result['f'] . "</li>";
              }
              echo "</ul>";
              break;
              
            case 'C':
              // Нумерованный список
              echo "<ol class='results-list'>";
              foreach ($results as $result) {
                echo "<li>f(" . $result['x'] . ") = " . $result['f'] . "</li>";
              }
              echo "</ol>";
              break;
              
            case 'D':
              // Табличная верстка
              echo "<table class='results-table'>";
              echo "<tr><th>№</th><th>x</th><th>f(x)</th></tr>";
              for ($j = 0; $j < count($results); $j++) {
                $result = $results[$j];
                echo "<tr>";
                echo "<td>" . ($j + 1) . "</td>";
                echo "<td>" . $result['x'] . "</td>";
                echo "<td>" . $result['f'] . "</td>";
                echo "</tr>";
              }
              echo "</table>";
              break;
              
            case 'E':
              // Блочная верстка
              echo "<div class='block-results'>";
              foreach ($results as $result) {
                echo "<div class='result-block'>f(" . $result['x'] . ") = " . $result['f'] . "</div>";
              }
              echo "</div>";
              break;
              
            default:
              echo "<p class='no-results'>Неизвестный тип верстки: $type</p>";
              break;
          }
        } else {
          echo "<p class='no-results'>Результаты не были вычислены или все значения отфильтрованы.</p>";
        }
        
        echo "</div>";
        
        if ($count > 0) {
          $average = round($sum / $count, 3);
          echo "<div class='statistics'>";
          echo "<h3>Статистика вычислений</h3>";
          echo "<table class='stats-table'>";
          echo "<tr><td>Количество вычисленных значений:</td><td>" . $count . "</td></tr>";
          echo "<tr><td>Минимальное значение функции:</td><td>" . $min_value . "</td></tr>";
          echo "<tr><td>Максимальное значение функции:</td><td>" . $max_value . "</td></tr>";
          echo "<tr><td>Сумма всех значений:</td><td>" . round($sum, 3) . "</td></tr>";
          echo "<tr><td>Среднее арифметическое:</td><td>" . $average . "</td></tr>";
          echo "</table>";
          echo "</div>";
        } else {
          echo "<p class='no-results'>Нет вычисленных значений для отображения статистики.</p>";
        }
        ?>
      </div>
    </main>

    <footer>
      <div class="footer-content">
        <p>Тип верстки: 
          <?php 
          switch($type) {
            case 'A': echo "Простая текстовая верстка"; break;
            case 'B': echo "Маркированный список"; break;
            case 'C': echo "Нумерованный список"; break;
            case 'D': echo "Табличная верстка"; break;
            case 'E': echo "Блочная верстка"; break;
            default: echo "Неизвестный тип";
          }
          ?>
        </p>
        <p>Московский политехнический университет</p>
        <p>© 2025 Лабораторная работа №9</p>
      </div>
    </footer>
  </body>
</html>