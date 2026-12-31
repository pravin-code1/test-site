import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import Layout from './components/layout/Layout';
import Home from './pages/Home';
import AiCostFeature from './pages/AiCostFeature';

function App() {
  return (
    <Router>
      <Routes>
        <Route path="/" element={<Layout />}>
          <Route index element={<Home />} />
          <Route path="ai-cost" element={<AiCostFeature />} />
        </Route>
      </Routes>
    </Router>
  );
}

export default App;
