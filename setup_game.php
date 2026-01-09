<form action="play_game.php" method="GET">
    <input type="hidden" name="game_id" value="<?php echo $game_id; ?>">
    <label>No. of Choices</label>
    <select name="limit">
        <option value="4">2</option>
        <option value="4">4</option>
        <option value="8">6</option>
        <option value="8">8</option>
        <option value="16">16</option>
        <option value="32">32</option>
    </select>
    <button type="submit">Start</button>
</form>