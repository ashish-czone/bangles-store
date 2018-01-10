import React, { Component } from 'react';
import qs from 'qs'

class Pagination extends Component {

    constructor(props){
        super(props);
        this.props = props;
    }

    selectPage(page) {
        if(this.props.fetchRecordsFunc){
            this.props.fetchRecordsFunc(page);
        }else{
            let params = Object.assign({}, qs.parse(window.location.search.replace('?', '')), {
                page: page
            });

            window.location.href = window.location.href.replace(window.location.search, '')+ '?'+ qs.stringify(params);
        }

    }

    getPages() {
        if (this.props.params.per_page === -1) {
            return 0;
        }

        if (this.props.params.per_page === 0) {
            return this.props.params.last_page;
        }

        let start = this.props.params.current_page - this.props.params.per_page,
            end   = this.props.params.current_page + this.props.params.per_page,
            pages = [],
            index;

        start = start < 1 ? 1 : start;
        end   = end >= this.props.params.last_page ? this.props.params.last_page : end;

        for (index = start; index <= end; index++) {
            pages.push(index);
        }

        return pages;
    }

    render(){
        let _this = this;
        let props = this.props.params? this.props : {params: {}}
        return <div className={props.className + " well clearfix"}>
            <strong className="pull-left">
                <span>Results: </span>
                {props.params.current_page !== undefined &&
                <span className="results-set">
                {(props.params.current_page === 1) ? 1 : (props.params.current_page - 1) * props.params.per_page + 1}
                -
                {props.params.total < props.params.current_page * props.params.per_page? props.params.total: props.params.current_page * props.params.per_page}
                </span>
                }
                <span> of </span>
                <span className="results-total">{props.params.total}</span>
            </strong>
            <nav>
                {props.params.total > props.params.per_page &&
                <ul className="pull-right pagination pagination-sm">

                    <li className={props.params.prev_page_url === null ? 'disabled':''}>
                        <a className="pagination-anchor" onClick={this.selectPage.bind(this, 1)}>‹‹</a>
                    </li>

                    <li className={props.params.prev_page_url === null ? 'disabled':''}>
                        <a className="pagination-anchor"
                           onClick={this.selectPage.bind(this, props.params.current_page - 1)}>‹</a>
                    </li>

                    {this.getPages().map((n) => {
                        return <li key={n} className={ n === props.params.current_page ? 'active' : '' }>
                            <a className={ n !== props.params.current_page ? 'pagination-anchor' : ''}
                               onClick={_this.selectPage.bind(_this, n)}>{n}</a>
                        </li>
                    })}
                    <li className={props.params.next_page_url === null ? 'disabled':''}>
                        <a className="pagination-anchor"
                           onClick={this.selectPage.bind(this, props.params.current_page + 1)}>›</a>
                    </li>
                    <li className={props.params.next_page_url === null ? 'disabled':''}>
                        <a className="pagination-anchor"
                           onClick={this.selectPage.bind(this, props.params.last_page)}>››</a>
                    </li>
                </ul>
                }
            </nav>
        </div>



    }
}

export default Pagination;
