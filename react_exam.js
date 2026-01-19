let timeLeft = DURATION;
let answers = {};

function startTimer(){
  const timerEl = document.getElementById("timer");
  setInterval(() => {
    let m = Math.floor(timeLeft / 60);
    let s = timeLeft % 60;
    timerEl.innerText = `Time Left: ${m}:${s < 10 ? '0'+s : s}`;
    timeLeft--;
    if(timeLeft <= 0){
      submitExam();
    }
  }, 1000);
}

function submitExam(){
  fetch("submit_exam.php", {
    method: "POST",
    headers: {"Content-Type":"application/json"},
    body: JSON.stringify({exam_id: EXAM_ID, answers})
  }).then(() => {
    alert("Exam submitted!");
    window.location = "exams.php";
  });
}

const ExamApp = () => {
  const [questions,setQuestions] = React.useState([]);

  React.useEffect(() => {
    fetch("../api/get_questions.php?exam_id="+EXAM_ID)
      .then(res=>res.json())
      .then(data=>setQuestions(data));
    startTimer();
  },[]);

  return React.createElement("div", null,
    questions.map((q,i)=>
      React.createElement("div",{key:i,style:{background:"#fff",padding:"10px",margin:"10px"}},
        React.createElement("b",null,(i+1)+". "+q.question),
        ["A","B","C","D"].map(opt =>
          React.createElement("div",{key:opt},
            React.createElement("input",{
              type:"radio",
              name:q.id,
              onChange:()=>answers[q.id]=opt
            }),
            q["option_"+opt.toLowerCase()]
          )
        )
      )
    ),
    React.createElement("button",{onClick:submitExam,style:{background:"orange",color:"white"}}, "Submit Exam")
  );
};

ReactDOM.render(
  React.createElement(ExamApp),
  document.getElementById("exam-root")
);