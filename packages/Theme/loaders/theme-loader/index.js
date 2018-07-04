// Loader adding a header
var glob = require("glob");
var loaderUtils = require('loader-utils');
const quotedString = /(['"])(.*?)\1/;
const trailingSlash = /\/$/;

module.exports = function(source) {
    this.cacheable();
    const options = {};
    options.sync = true;

    let { test = "~theme/", delimiter = '\n' } = options;
    const qualifier = new RegExp(`^.*${test}(.*)$`, 'gm');

    function expandGlob(result) {
        if (!result) return;
        const [match, quote, matchedcontent] = result;
        const content = matchedcontent.replace('~theme/', '');
        const offset = result.index;
        const line = result.input;


        let pre = line.slice(0, offset),
            post = line.slice(offset + match.length);

        options.cwd = this.context;

        const watchDir = __dirname+"/../../..";

        const dirGlob = new glob.Glob(
            trailingSlash.test(content) ?  content : `${content}/`, options);

        dirGlob.found
            .forEach(directory => this.addContextDependency(directory));

        const fileOptions = Object.create(options);
        if (!options.hasOwnProperty('nodir')) {
            fileOptions.nodir = true;
        }
        fileOptions.cwd = this.context;
        fileOptions.cache = dirGlob.cache;
        fileOptions.statCache = dirGlob.statCache;

        let files = glob.sync(watchDir+'/**/'+content, fileOptions)
            .map(filename => {
                filename = filename.replace(watchDir+'/', '');
                return `${pre}${quote}${filename}${quote}${post}`
            })
            .join(delimiter);

        return files;
    }

    function expandLine(line, payload) {
        if (!(payload && payload.trim())) return line;
        return expandGlob.call(this, quotedString.exec(line)) || line;
    }

    return source.replace(qualifier, expandLine.bind(this));
};