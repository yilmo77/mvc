<h1>Welcome to MVC Framework</h1>
<p>This is a simple PHP 8.2 MVC framework.</p>

<h2>Blog</h2>
<table>
    <thead>
    <tr>
        <th>Name</th>
        <th>Text</th>
        <th>Link</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($blogs as $blog): ?>
        <tr>
            <td><?=$blog->name ?? '' ?></td>
            <td><?=$blog->text ?? '' ?></td>
            <td><?=$blog->link ?? '' ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>