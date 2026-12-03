#include <stdio.h>
#include <string.h>


int main(void) {
    const char *fpath = "test_input.txt";
    // const char *fpath = "input.txt";

    FILE *file = fopen(fpath, "r");

    char lines[100][100];
    int count = 0;

    while (count < 100 && fgets(lines[count], 100, file)) {
        lines[count][strcspn(lines[count], "\r\n")] = '\0';
        count++;
    }

    fclose(file);

    for (int i = 0; i < count; i++) {
        printf("%s\n", lines[i]);
    }
}
