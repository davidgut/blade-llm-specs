import { exec } from 'child_process';

export default function bladeLLMSpecs(options = {}) {
    const command = options.command || 'php artisan blade-specs:generate';

    return {
        name: 'blade-llm-specs',
        handleHotUpdate({ file, server }) {
            if (file.endsWith('.blade.php')) {
                exec(command, (error, stdout, stderr) => {
                    if (error) {
                        console.error(`[blade-llm-specs] Error: ${error.message}`);
                        return;
                    }
                    // Optional: log output
                    // console.log(`[blade-llm-specs] ${stdout}`);
                });
            }
        }
    };
}
