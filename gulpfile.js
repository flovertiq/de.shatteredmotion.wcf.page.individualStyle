var gulp = require('gulp');
var tar = require('gulp-tar');
var mergeStream = require('merge-stream');

const PLUGIN_NAME = 'de.shatteredmotion.wcf.page.individualStyle';

gulp.task('default', function () {
    var acpTemplates = gulp.src('src/acptemplates/*.tpl').pipe(tar('acptemplates.tar'));
    var files = gulp.src('src/files/**').pipe(tar('files.tar'));

    mergeStream(gulp.src(['src/**/*', '!src/acptemplates{,/**}', '!src/files{,/**}']))
        .add(files)
        .add(acpTemplates)
        .pipe(tar(PLUGIN_NAME + '.tar'))
        .pipe(gulp.dest('./'));
});

gulp.task('watch', ['default'], function () {
    gulp.watch('src/**/*', ['default']);
});
