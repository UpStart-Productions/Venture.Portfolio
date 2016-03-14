//
// Users Resume
// This controller gets, renders, and updates user resume question like:
// About Me, Who do I Serve...anything an account owner puts into the
// PType Resume Questions section.
//
app.controller('UsersResumeCtrl', function ($scope, $http, $routeParams)
{
  // Load the portfolio type data.
  $http.get('/api/v1/portfolios/' + $routeParams.portfolio + '?account_id=' + site.account_id).success(function (json) {
    $scope.portfolio = json.data;
  });

  // Test
  $scope.questions = [
    { questionType: 'heading', questionLabel: 'Heading 1', questionValues: '' },
    { questionType: 'select', questionLabel: 'I am a select menu', questionValues: [
      'Option 1', 'Option 2', 'Option 3'
    ]},
    { questionType: 'checkbox', questionLabel: 'Checkbox Yo!', questionValues: ['Click me please','Never click me'] },
    { questionType: 'radio', questionLabel: 'Radio Buttons Yo!', questionValues: [
      'Radio 1', 'Radio 2', 'Radio 3'
    ]},
    { questionType: 'textarea', questionLabel: 'I am a textarea' },
    { questionType: 'textbox', questionLabel: 'I am a text box' },
    { questionType: 'checkbox-other', questionLabel: 'Radio Buttons Yo!', questionValues: [
      'Radio 1', 'Radio 2', 'Radio 3'
    ]},
    { questionType: 'date', questionLabel: 'When did you become an intervener?' },
    { questionType: 'file-upload', questionLabel: 'Upload a file here.' },
    { questionType: 'spacer' },
    { questionType: 'heading', questionLabel: 'Who I serve.' },

    { questionType: 'who-i-serve', questionLabel: 'Information for Student 1' },
    { questionType: 'who-i-serve', questionLabel: 'Information for Student 2' },
    { questionType: 'who-i-serve', questionLabel: 'Information for Student 3' }
  ];
});
