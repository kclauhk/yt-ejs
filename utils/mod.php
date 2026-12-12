<?php
return [
    'yt.solver.lib.min.js' => fn($v) => $v . '
        // required when using EJS script version 0.9.0
        function require(name) {
          const result = (lib?.lib ?? lib)[name];
          if (!result) {
            throw `Missing library: ${name}`;
          }
          return result;
        }
        if (typeof structuredClone !== "function") {
          function structuredClone(x) { return JSON.parse(JSON.stringify(x)); }
        }
/*
',
    'yt.solver.core.min.js' => fn($v) => $v . '
        // required when using EJS script version 0.9.0
        var a$ = jsc; jsc = (v) => a$.default(v);
'];
