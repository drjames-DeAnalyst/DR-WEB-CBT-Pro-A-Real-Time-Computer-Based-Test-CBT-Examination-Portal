const App = () => {
  return React.createElement(
    'div',
    {style:{padding:'20px',border:'2px solid orange'}},
    'React Dashboard Loaded Successfully'
  );
};

ReactDOM.render(
  React.createElement(App),
  document.getElementById('react-root')
);