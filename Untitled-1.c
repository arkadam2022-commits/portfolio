#include<stdio.h>
#include<unistd.>
int main(){

    pid_t pid=fork();
    if(pid<0){

        printf("fork failled/n");
    }

    else if(pid==0){
        printf("child process execution(PID:%d),parent PID:%d/n);
    }

    else{
        printf("parent process execution(PID:%d)/n");
    }
    return 0;
}