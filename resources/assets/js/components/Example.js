import React, { Component } from 'react';
import ReactDOM from 'react-dom';

export default class Example extends Component {

    render() {
        return (
            <div className="container">
                <div className="row">
                    <div className="col-md-8 col-md-offset-2">
                        <div className="panel panel-default">
                            <div className="panel-heading">{this.props.title}</div>

                            <div className="panel-body">
                                I'm an example component!
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        );
    }
}

if (document.getElementById('example')) {
    let props = JSON.parse(document.getElementById('example').getAttribute('props'));
    ReactDOM.render(<Example {...props}/>, document.getElementById('example'));
}
